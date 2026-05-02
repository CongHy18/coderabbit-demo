<?php

namespace NASANICORE\Helpers\Ckfinder\Controller;

use CKSource\CKFinder\CKFinder;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\HttpKernel;
use CKSource\CKFinder\Event\CKFinderEvent;
use Symfony\Component\HttpKernel\Kernel;

class CKFinderController
{
    protected CKFinder $connector;

    public function __construct()
    {
        $config = config('ckfinder');

        $folderUser = (session()->get('folderuser') ?: '');
        $root = public_path();
        if (!is_dir($root)) {
            mkdir($root, 0755, true);
            mkdir($root . '/files', 0755, true);
            mkdir($root . '/images', 0755, true);
        }
        $config['backends'][0]['root'] = public_path("$folderUser/");
        $config['backends'][0]['baseUrl'] = config('app.asset') . 'upload' . $folderUser . "/";

        $folders = array_filter(glob($root . '/*'), function ($dir) {
            $name = basename($dir);
            return is_dir($dir) && !in_array($name, ['files', 'images']);
        });
        foreach ($folders as $folder) {
            $folderName = basename($folder);
            $config['resourceTypes'][] = [
                'name'              => $folderName,
                'directory'         => $folderName,
                'maxSize'           => 0,
                'deniedExtensions'  => '',
                'backend'           => 'default',
            ];
        }
        $this->connector = new CKFinder($config);
        $this->connector->on(CKFinderEvent::BEFORE_COMMAND_FILE_UPLOAD, function (CKFinderEvent $appvent) {
            $workingFolder = $appvent->getContainer()->getWorkingFolder();
            $currentFolderPath = $workingFolder->getPath();
            $backend = $workingFolder->getBackend();
            $config = $appvent->getContainer()->getConfig()->get('backends');
            $maxFile = $config['default']['maxFilesDir'];
            $files = $backend->listContents($currentFolderPath, true);
            $imageCount = 0;
            foreach ($files as $file) $imageCount++;
            if ($imageCount >= $maxFile) {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'error' => [
                        'message' => 'Số lượng file trong thư mục đã tối đa. Vui lòng tạo thư mục mới và upload!'
                    ]
                ));
                die();
            }
            return true;
        });
    }

    /**
     * CKFinder connector endpoint
     */
    public function requestAction(Request $request)
    {
        return $this->connector->run();
    }

    /**
     * CKFinder browser UI
     */
    public function browserAction(Request $request)
    {
        return view('ckfinder.browser');
    }


    public function examplesAction($example = null)
    {
        $example = strtolower($example);

        $knownExamples = [
            'integration' => ['widget', 'popups', 'modals', 'full-page', 'full-page-open'],
            'ckeditor' => ['ckeditor'],
            'skins' => ['skins-moono', 'skins-jquery-mobile'],
            'user-interface' => ['user-interface-default', 'user-interface-compact', 'user-interface-mobile', 'user-interface-listview'],
            'localization' => ['localization'],
            'other' => ['other-read-only', 'other-custom-configuration'],
            'plugin-examples' => ['plugin-examples'],
        ];

        $navInfo = ['section' => null, 'sample' => null];

        foreach ($knownExamples as $section => $examples) {
            if (in_array($example, $examples)) {
                $navInfo['section'] = $section;
                $navInfo['sample'] = $example;

                return view('ckfinder::samples/' . $example, $navInfo);
            }
        }

        return view('ckfinder::samples/index', $navInfo);
    }
}
