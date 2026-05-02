<?php
session_start();
/*require __DIR__ . '/vendor/autoload.php';
use Dotenv\Dotenv;
// Load file .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();*/
$urlcss = 'https://demo67v2.ninavietnam.org/template/';
function loadEnv($file = __DIR__ . '/.env')
{
    $vars = [];
    if (!file_exists($file)) return $vars;
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        $vars[trim($key)] = trim($value);
    }
    return $vars;
}
function getFilteredColumns($pdo, $table)
{
    $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table`");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $filtered = [];
    foreach ($columns as $column) {
        $colName = strtolower($column['Field']); // tên cột viết thường
        if (
            $colName === 'id' ||
            strpos($colName, 'name') !== false ||
            strpos($colName, 'ten') !== false ||
            strpos($colName, 'desc') !== false ||
            strpos($colName, 'mota') !== false ||
            strpos($colName, 'content') !== false ||
            strpos($colName, 'noidung') !== false ||
            strpos($colName, 'hienthi') !== false ||
            strpos($colName, 'dienthoai') !== false ||
            strpos($colName, 'phone') !== false ||
            strpos($colName, 'status') !== false
        ) {
            $filtered[] = $column['Field'];
        }
    }

    return $filtered;
}
// Lấy thông tin từ biến môi trường
// admin/lib
$libPath = __DIR__ . '/admin/lib/';
// libraries
$libraryPath = __DIR__ . '/libraries/';
$checklang = $libraryPath . 'lang';

if (!file_exists(__DIR__ . '/.env')) {
    // admin có chứa thư mục lib
    if (is_dir($libPath)) {
        define('_lib', $libPath);
        $configPath = $libPath . 'config.php';
        if (!file_exists($configPath)) {
            die("❌ Không tìm thấy file config tại $configPath");
        }
        include_once $configPath;
        $host = 'localhost'; //$config['database']['servername']??;
        $db = $config['database']['database'];
        $user = $config['database']['username'];
        $pass = $config['database']['password'];
        //echo '✅ Database hiện tại :'.$db.'<br>';
        // bên ngoài có thư mục libraries |  có 2 dạng
    } else {
        if (is_dir($checklang)) {
            //die('libraries mới');
            define('LIBRARIES', $libraryPath);
        } else {
            //die('libraries cũ');
            define('_lib', $libraryPath);
        }
        $configPath = $libraryPath . 'config.php';
        if (!file_exists($configPath)) {
            die("❌ Không tìm thấy file config tại $configPath");
        }
        include_once $configPath;
        $host = $config['database']['servername'] ?? $config['database']['host'];
        $db = $config['database']['database'] ?? $config['database']['dbname'];
        $user = $config['database']['username'];
        $pass = $config['database']['password'];
    }
    /*$pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass
    );*/
    try {
        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // Bắt lỗi dưới dạng Exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Trả về kết quả dạng mảng kết hợp
            PDO::ATTR_EMULATE_PREPARES => false                // Tắt giả lập prepare để tăng bảo mật
        ]);
        echo '✅ Database :' . $db . '<br><br>';
        // echo "✅ Kết nối thành công";
    } catch (PDOException $e) {
        echo 'Host: ' . $host . ' / dbname: ' . $db . ' / username: ' . $user . ' / password: ' . $pass . '<br>';
        die("❌ Kết nối thất bại: " . $e->getMessage());
    }
    // file env tồn tại
} else {
    //echo ".env file tồn tại.";die();
    $_ENV = loadEnv();
    $host = $_ENV['DB_HOST'];
    $db   = $_ENV['DB_DATABASE'];
    $user = $_ENV['DB_USERNAME'];
    $pass = $_ENV['DB_PASSWORD'];
    $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass
    );
    echo '✅ Database ' . $db . '<br><br>';
}
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    die("Lỗi kết nối DB: " . $e->getMessage());
}
$columnName = 'slugvi';
$tablesWithSlugvi = [];
try {
    // Lấy danh sách tất cả các bảng
    $stmt = $pdo->query("SHOW TABLES");
    $allTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    // Kiểm tra từng bảng
    foreach ($allTables as $v) {
        $check = $pdo->prepare("
            SELECT COUNT(*) 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = :db 
              AND TABLE_NAME = :table 
              AND COLUMN_NAME = :column
        ");
        $check->execute([
            'db' => $db,
            'table' => $v,
            'column' => $columnName
        ]);

        if ($check->fetchColumn() > 0) {
            $tablesWithSlugvi[] = $v;
        }
    }
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['themngonngu'] ?? '') == '1') {

    // Helpers
    $isValidIdentifier = function(string $s): bool {
        return (bool)preg_match('/^[A-Za-z0-9_]+$/', $s);
    };

    $suffixReplace = function(string $col, string $from, string $to): ?string {
        // Chỉ thay hậu tố ở CUỐI tên cột
        if ($from === '' || $to === '') return null;
        if (substr($col, -strlen($from)) !== $from) return null;
        return substr($col, 0, -strlen($from)) . $to;
    };

    $fromLang = trim($_POST['fromLang'] ?? '');
    $toRaw    = trim($_POST['toLang'] ?? '');

    // Nhận nhiều bảng từ select multiple
    $selectedTables = $_POST['tables'] ?? [];
    if (!is_array($selectedTables)) $selectedTables = [$selectedTables];
    $selectedTables = array_values(array_filter(array_map('trim', $selectedTables)));

    // Parse nhiều ngôn ngữ: cn,ko,jp...
    $toLangs = array_values(array_unique(array_filter(
        array_map('trim', explode(',', $toRaw))
    )));

    $mess = '';

    // Validate cơ bản
    if (!$isValidIdentifier($fromLang)) {
        echo "<h4 class='title-tb'>Ngôn ngữ gốc không hợp lệ.</h4>";
        exit;
    }
    foreach ($toLangs as $lg) {
        if (!$isValidIdentifier($lg)) {
            echo "<h4 class='title-tb'>Ngôn ngữ mới không hợp lệ: <code>" . htmlspecialchars($lg) . "</code></h4>";
            exit;
        }
    }
    if (empty($selectedTables)) {
        echo "<h4 class='title-tb'>Bạn chưa chọn bảng nào.</h4>";
        exit;
    }

    try {
        foreach ($selectedTables as $table) {

            // Validate tên bảng vì ALTER TABLE không bind parameter cho identifier
            if (!$isValidIdentifier($table)) {
                $mess .= "<p>Bỏ qua bảng không hợp lệ: <code>" . htmlspecialchars($table) . "</code></p>";
                continue;
            }

            // 1) Lấy các cột kết thúc bằng fromLang
            $stmt = $pdo->prepare("
                SELECT COLUMN_NAME, COLUMN_TYPE, CHARACTER_SET_NAME, COLLATION_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = :dbname
                  AND TABLE_NAME   = :table
                  AND COLUMN_NAME LIKE :pattern
            ");
            $stmt->execute([
                'dbname'   => $db,
                'table'    => $table,
                'pattern'  => '%' . $fromLang, // LIKE '%vi' => kết thúc bằng 'vi'
            ]);
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($columns)) {
                $mess .= "<p><strong>Bảng <code>" . htmlspecialchars($table) . "</code>:</strong> Không tìm thấy cột nào kết thúc bằng '<code>" . htmlspecialchars($fromLang) . "</code>'</p>";
                continue;
            }

            // 2) Lấy danh sách cột hiện có để check tồn tại (tránh query COUNT(*) lặp)
            $stmtExist = $pdo->prepare("
                SELECT COLUMN_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = :dbname
                  AND TABLE_NAME   = :table
            ");
            $stmtExist->execute(['dbname' => $db, 'table' => $table]);
            $existingCols = [];
            foreach ($stmtExist->fetchAll(PDO::FETCH_COLUMN) as $c) {
                $existingCols[$c] = true;
            }

            $addStmts = [];

            foreach ($columns as $col) {
                $oldCol = $col['COLUMN_NAME'];
                $type   = $col['COLUMN_TYPE'];

                // giữ charset/collation cho text/char
                if (stripos($type, 'char') !== false || stripos($type, 'text') !== false) {
                    $charset = $col['CHARACTER_SET_NAME'];
                    $collate = $col['COLLATION_NAME'];
                    if ($charset && $collate) {
                        $type .= " CHARACTER SET $charset COLLATE $collate";
                    }
                }

                foreach ($toLangs as $lang) {
                    $newCol = $suffixReplace($oldCol, $fromLang, $lang);
                    if ($newCol === null) continue;

                    // Nếu đã tồn tại thì bỏ qua
                    if (isset($existingCols[$newCol])) continue;

                    $addStmts[] = "ADD COLUMN `" . str_replace('`', '``', $newCol) . "` $type DEFAULT NULL";
                    $existingCols[$newCol] = true; // cập nhật để tránh trùng trong cùng lượt
                }
            }

            if (!empty($addStmts)) {
                $alterSQL = "ALTER TABLE `" . str_replace('`', '``', $table) . "`\n" . implode(",\n", $addStmts) . ";";
                $pdo->exec($alterSQL);
                $mess .= "<p>Tạo trường thành công cho bảng <code>" . htmlspecialchars($table) . "</code></p>";
            } else {
                $mess .= "<p>Không có cột nào cần thêm cho bảng <code>" . htmlspecialchars($table) . "</code></p>";
            }
        }

    } catch (PDOException $e) {
        $mess .= "<p>Lỗi CSDL: " . htmlspecialchars($e->getMessage()) . "</p>";
    }

    echo "<h4 class='title-tb'>{$mess}</h4>";
    echo "<br><a href='copySql.php'>Trang chủ</a>";
}



if (!empty($_POST) && isset($_POST['themntruong']) && $_POST['themntruong'] == 1) {
    $columnold = $_POST['columnold'] ?? '';
    $columnnew = trim($_POST['columnnew'] ?? '');
    $table = $_POST['table2'] ?? '';
    if (!$table || !$columnold || !$columnnew) {
        echo "<p class='error'>Thiếu thông tin cần thiết</p>";
        echo "<br><a href='copySql.php'>Trang chủ</a>";
        return;
    }
    try {
        // Truy vấn thông tin cột gốc
        $stmt = $pdo->prepare("
            SELECT COLUMN_NAME, COLUMN_TYPE, CHARACTER_SET_NAME, COLLATION_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_NAME = :table
              AND COLUMN_NAME = :col
              AND TABLE_SCHEMA = :dbname
        ");
        $stmt->execute([
            'table' => $table,
            'col' => $columnold,
            'dbname' => $db
        ]);
        $col = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$col) {
            echo "<p class='error'>❌ Không tìm thấy cột <code>$columnold</code> trong bảng <code>$table</code></p>";
            echo "<br><a href='copySql.php'>Trang chủ</a>";
            return;
        }
        $type = $col['COLUMN_TYPE'];
        if (strpos($type, 'char') !== false || strpos($type, 'text') !== false) {
            $charset = $col['CHARACTER_SET_NAME'];
            $collate = $col['COLLATION_NAME'];
            $type .= " CHARACTER SET $charset COLLATE $collate";
        }
        // Kiểm tra nếu cột mới đã tồn tại
        $check = $pdo->prepare("
            SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_NAME = :table AND COLUMN_NAME = :newCol AND TABLE_SCHEMA = :dbname
        ");
        $check->execute([
            'table' => $table,
            'newCol' => $columnnew,
            'dbname' => $db
        ]);
        if ($check->fetchColumn() == 0) {
            // Tạo cột mới
            $alterSQL = "ALTER TABLE `$table` ADD COLUMN `$columnnew` $type DEFAULT NULL;";
            $pdo->exec($alterSQL);
            echo "<p class='success'>✅ Đã thêm cột <code>$columnnew</code> vào bảng <code>$table</code></p>";
            echo "<br><a href='copySql.php'>Trang chủ</a>";
        } else {
            echo "<p class='info'>ℹ️ Cột <code>$columnnew</code> đã tồn tại trong bảng <code>$table</code></p>";
            echo "<br><a href='copySql.php'>Trang chủ</a>";
        }
    } catch (PDOException $e) {
        echo "<p class='error'>❌ Lỗi CSDL: " . $e->getMessage() . "</p>";
        echo "<br><a href='copySql.php'>Trang chủ</a>";
    }
}


if (!empty($_POST) && isset($_POST['themslug']) && $_POST['themslug'] == 1) {
    $tables = $_POST['table3'] ?? [];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT * FROM `$table`");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        var_dump($rows);
        die('xxx');
    }
}

if (!empty($_POST) && isset($_POST['langs']) && $_POST['langs'] == 1) {
    $templateDir = $_POST['template'];
    $outputJson = $_POST['dir'];
    $translations = [];
    // Duyệt tất cả các file .blade.php trong thư mục (đệ quy)
    $directory = new RecursiveDirectoryIterator($templateDir);
    $iterator = new RecursiveIteratorIterator($directory);
    $regex = new RegexIterator($iterator, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);
    foreach ($regex as $file) {
        $filePath = $file[0];
        $content = file_get_contents($filePath);
        // Tìm các chuỗi __('web.*')
        preg_match_all("/__\(\s*[\"']web\.([a-zA-Z0-9_]+)[\"']\s*\)/", $content, $matches);
        if (!empty($matches[1])) {
            foreach ($matches[1] as $key) {
                if (!isset($translations[$key])) {
                    $translations[$key] = "";
                }
            }
        }
    }
    // Ghi ra file JSON
    file_put_contents($outputJson, json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    echo "✅ Đã ghi các key vào file1:  $outputJson".'<br><br>';
}

?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Thêm Trường Mới</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", sans-serif;
            background-color: #f4f6f8;
            display: block;
            height: 100vh;
            text-align: center !important;
            margin: 0;
            padding: 20px;
        }

        a {
            background: #ffd991;
            padding: 6px 10px;
            margin-bottom: 20px;
            display: inline-block;
            border-radius: 6px;
        }

        h2 {
            font-size: 18px !important
        }

        .form-container {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 350px;
            margin: 0px auto;
            text-align: left;
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px !important;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__rendered {}

        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .note {
            font-size: 13px;
            color: #777;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .position-relative {
            position: relative;
        }

        .title-tb {
            position: absolute;
            text-align: center;
            color: #f00;
            font-size: 15px;
            width: 100%;
            top: 20px;
            max-height: 100px;
            overflow-x: hidden;
        }

        .flex-wap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .chia2 {
            width: 47%;
            max-width: 370px;
        }

        .chia3 {
            width: 30%;
            max-width: 370px;
        }
    </style>

    <link rel="stylesheet" href="<?= $urlcss ?>assets/admin/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?= $urlcss ?>assets/admin/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?= $urlcss ?>assets/admin/vendor/libs/select2/select2.css" />
</head>

<body>
    <div class="flex-wap">
        <div class="chia3">
            <div class="form-container light-style">
                <h2>Thêm Trường Ngôn Ngữ Mới</h2>

                <form action="" method="post">
                <label for="tables">Chọn bảng</label>
                <select name="tables[]" id="tables" class="form-control select2" multiple="multiple" required>
                    <?php foreach ($tables as $table): ?>
                    <option value="<?= htmlspecialchars($table) ?>"><?= htmlspecialchars($table) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="fromLang">Ngôn ngữ gốc</label>
                <input type="text" id="fromLang" name="fromLang" placeholder="ví dụ: vi" required>
                <div class="note">Hậu tố hiện tại như <code>vi</code>, <code>en</code>...</div>

                <label for="toLang">Ngôn ngữ mới</label>
                <input type="text" id="toLang" name="toLang" placeholder="ví dụ: cn" required>
                <div class="note">Có thể thêm nhiều: <code>cn,ko,jp</code>...</div>

                <input type="hidden" name="themngonngu" value="1">
                <button type="submit">Tạo Trường</button>
                </form>
            </div>
        </div>


        <div class="chia3">
            <div class="form-container light-style">
                <h2>Thêm Trường Mới</h2>
                <form action="" method="post">
                    <label for="table2">Chọn bảng:</label>
                    <select name="table2" id="table2" class="form-control" required>
                        <option value="">-- Chọn một bảng --</option>
                        <?php foreach ($tables as $table): ?>
                            <option value="<?= htmlspecialchars($table) ?>" <?= (isset($_GET['table2']) && $_GET['table2'] === $table) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($table) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php
                    $selectedTable = $_GET['table2'] ?? null; // lấy bảng đầu tiên được chọn
                    $filteredColumns = [];

                    if ($selectedTable) {
                        $filteredColumns = getFilteredColumns($pdo, $selectedTable);
                    }
                    ?>
                    <label for="columnold">Chọn trường copy kiểu dữ liệu</label>
                    <select name="columnold" id="columnold" required class="form-control">
                        <option value="">-- Chọn một cột --</option>
                        <?php foreach ($filteredColumns as $col): ?>
                            <option value="<?= htmlspecialchars($col) ?>"><?= htmlspecialchars($col) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="note">Chọn trường gốc như <code>name_vi</code>, <code>mota_vi</code>...</div>

                    <label for="columnnew">Nhập tên trường mới</label>
                    <input type="text" id="columnnew" name="columnnew" placeholder="ví dụ: zalo" required>

                    <input type="hidden" name="themntruong" value="1">
                    <button type="submit">Tạo Trường</button>
                </form>
            </div>
        </div>

        <!-- <div class="chia3">
            <div class="form-container light-style">
                <h2>Chuyển dữ liệu sang bảng Slug</h2>
                <form action="" method="post">
                    <label for="table3">Chọn bảng:</label>
                    <select name="table3[]" id="table3" class="form-control" required>
                        <option value="">-- Chọn một bảng --</option>
                        <?php foreach ($tablesWithSlugvi as $table): ?>
                            <option value="<?= htmlspecialchars($table) ?>" <?= (isset($_GET['table3']) && $_GET['table3'] === $table) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($table) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="themslug" value="1">
                    <button type="submit">Tạo dữ liệu</button>
                </form>
            </div>
        </div> -->

        <div class="chia3">
            <div class="form-container light-style">
                <h2>Dịch ngôn ngữ (Áp dụng những trang có ngôn ngữ)</h2>
                <form action="" method="post">
                    <label for="table3">Chọn bảng:</label>
                    <input type="text" value="src/Views/templates" name="template" class="form-control" required />
                    <input type="text" value="src/Lang/vi/web.json" name="dir" class="form-control" required />
                    <input type="hidden" name="langs" value="1">
                    <button type="submit">Tạo dữ liệu</button>
                </form>
            </div>
        </div>
    </div>

    <script src="<?= $urlcss ?>assets/js/jquery.min.js"></script>
    <script src="<?= $urlcss ?>assets/admin/vendor/js/bootstrap.js"></script>
    <script src="<?= $urlcss ?>assets/admin/vendor/libs/select2/select2.js" defer></script>
    <script>
        $(document).ready(function() {
            const select2 = $('.select2');
            select2.each(function() {
                var $this = $(this);
                $this.wrap('<div class="position-relative mb-3"></div>').select2({
                    placeholder: 'Chọn bảng',
                    dropdownParent: $this.parent()
                });
            });
        });
    </script>
    <script>
        document.getElementById('table2').addEventListener('change', function() {
            const selected = this.value;

            if (selected) {
                const url = new URL(window.location.href);
                url.searchParams.set('table2', selected); // Gắn ?table2=tên_bảng
                window.location.href = url.toString(); // Redirect
            }
        });
    </script>
</body>

</html>