@extends("layout")
@section("content")
    <section class="section-info-user">
        <div class="container-custom">
            <div class="max-width py-3">
                <div class="box_info">
                    <div class="flex_info">
                        <div class="left_info">
                            @include("layout.toolMember")
                        </div>
                        <div class="right_info">
                            @if (isset($thongbao) && !empty($thongbao))
                                <div class="thongbao-form text-success mb-4">{!! $thongbao !!}</div>
                            @endif
                            <div class="container_load_info load1 mo">
                                <form class="form-user form-user-info validation-member" novalidate method="post" action="{{ url("member.info") . (request()->query("action") == "changepass" ? "?action=changepass" : "") }}" enctype="multipart/form-data">
                                    @if (isset($_GET["action"]) && $_GET["action"] == "changepass")
                                        <div class="title-user-info">
                                            <span>{{ __("web.doimatkhau") }}</span>
                                        </div>
                                        <label>{{ __("web.matkhaucu") }}</label>
                                        <div class="input-group input-user border-radius-5rem">
                                            <input type="password" class="form-control text-sm" id="old-password" name="old-password" placeholder="{{ __("web.nhapmatkhaucu") }}">
                                            <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                            @error("old-password")
                                                <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                        <label>{{ __("web.matkhaumoi") }}</label>
                                        <div class="input-group input-user border-radius-5rem">
                                            <input type="password" class="form-control text-sm" id="new-password" name="new-password" placeholder="{{ __("web.nhapmatkhaumoi") }}">
                                            <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                            @error("new-password")
                                                <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                        <label>{{ __("web.nhaplaimatkhaumoi") }}</label>
                                        <div class="input-group input-user border-radius-5rem">
                                            <input type="password" class="form-control text-sm" id="new-password-confirm" name="new-password-confirm" placeholder="{{ __("web.nhaplaimatkhaumoi") }}">
                                            <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                            @error("new-password-confirm")
                                                <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    @else
                                        <div class="title-user-info">
                                            <span>{{ __("web.thongtincanhan") }}</span>
                                        </div>
                                        <div class="row">
                                            {{-- <div class="col-lg-12">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label>{{ __("web.anhdaidien") }}:</label>
                                                        <div class="d-flex align-items-start align-items-sm-center custome-choose-file mb-3 gap-4">
                                                            <div class="pic-avatar-member">
                                                                <img src="{{ !empty($rowDetail["avatar"]) ? upload("user", $rowDetail["avatar"]) : assets("assets/images/profile.jpg") }} " alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
                                                            </div>
                                                            <div class="button-wrapper">
                                                                <label for="upload" class="btn btn-primary waves-effect waves-light mb-3 me-2" tabindex="0">
                                                                    <span class="d-none d-sm-block">{{ __("web.chonhinhanh") }}</span>
                                                                    <i class="ti ti-upload d-block d-sm-none"></i>
                                                                    <input type="file" name="avatar" id="upload" class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                                                </label>
                                                                <button type="button" class="btn btn-label-secondary account-image-reset waves-effect mb-3">
                                                                    <i class="ti ti-refresh-dot d-block d-sm-none"></i>
                                                                    <span class="d-none d-sm-block">{{ __("web.datlai") }}</span>
                                                                </button>
                                                                <div class="text-muted">Allowed JPG, PNG. Max size of 5MB
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                            <div class="col-md-6 col-sm-12">
                                                <label>{{ __("web.taikhoan") }}:<span class="text-danger">*</span></label>
                                                <div class="input-group input-user">
                                                    <input type="text" class="form-control input-not-readonly text-sm" id="username" name="username" placeholder="{{ __("web.tendangnhap") }}" value="{{ $rowDetail["username"] }}" required readonly>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <label>{{ __("web.sodienthoai") }}:<span class="text-danger">*</span></label>
                                                <div class="input-group input-user">
                                                    <input type="number" class="form-control text-sm" id="phone" name="phone" placeholder="{{ __("web.nhapdienthoai") }}" value="{{ $rowDetail["phone"] }}" required>
                                                    <div class="invalid-feedback">{{ __("web.vuilongnhapsodienthoai") }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <label>{{ __("web.hoten") }}:<span class="text-danger">*</span></label>
                                                <div class="input-group input-user">
                                                    <input type="text" class="form-control text-sm" id="fullname" name="fullname" placeholder="{{ __("web.nhaphoten") }}" value="{{ $rowDetail["fullname"] }}" required>
                                                    @error("fullname")
                                                        <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <label>Email:<span class="text-danger">*</span></label>
                                                <div class="input-group input-user">
                                                    <input type="email" class="form-control text-sm" id="email" name="email" placeholder="{{ __("web.nhapemail") }}" value="{{ $rowDetail["email"] }}" required>
                                                    @error("email")
                                                        <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-4 col-md-6 col-sm-12">
                                                <label>{{ __("web.ngaysinh") }}:</label>
                                                <div class="input-group input-user">
                                                    <input type="text" class="form-control flatpickr-input text-sm" id="birthday" name="birthday" placeholder="{{ __("web.nhapngaysinh") }}" value="{{ !empty($rowDetail["birthday"]) ? \Carbon\Carbon::parse($rowDetail["birthday"])->format("d/m/Y") : 0 }}" readonly="readonly">
                                                </div>
                                            </div> --}}
                                            {{-- <div class="col-lg-4 col-md-6 col-sm-12">
                                                <label>{{ __("web.gioitinh") }}:</label>
                                                <select name="gender" id="gender" class="form-control select2 text-sm">
                                                    <option value="">{{ __('web.chongioitinh') }}</option>
                                                    <option value="1" {{ ($rowDetail["gender"] ?? 0) == 1 ? "selected" : "" }}>Nam</option>
                                                    <option value="2" {{ ($rowDetail["gender"] ?? 0) == 2 ? "selected" : "" }}>{{ __('web.nu') }}</option>
                                                </select>
                                            </div> --}}
                                        </div>
                                        {{-- <div class="title-user-info mt-2">
                                            <span>{{ __("web.thongtinnhanhang") }}</span>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group input-user text-sm">
                                                    <label>{{ __("web.tinhthanh") }}:</label>
                                                    {!! Nina::getAjaxPlaceUser("city", __("web.chondanhmuc"), $rowDetail["id_city"] ?? 0) !!}
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group input-user text-sm">
                                                    <label>{{ __("web.quanhuyen") }}:</label>
                                                    {!! Nina::getAjaxPlaceUser("district", __("web.chondanhmuc"), $rowDetail["id_district"] ?? 0, $rowDetail["id_city"] ?? 0) !!}
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group input-user text-sm">
                                                    <label>{{ __("web.phuongxa") }}:</label>
                                                    {!! Nina::getAjaxPlaceUser("ward", __("web.chondanhmuc"), $rowDetail["id_ward"] ?? 0, $rowDetail["id_city"] ?? 0, $rowDetail["id_district"] ?? 0) !!}
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <label>{{ __("web.sonhaduong") }}:<span class="text-danger">*</span></label>
                                                <div class="input-group input-user">
                                                    <input type="text" class="form-control text-sm" id="address" name="address" placeholder="{{ __("web.nhapdiachi") }}" value="{{ $rowDetail["address"] }}" required>
                                                    @error("address")
                                                        <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div> --}}
                                    @endif
                                    <div class="button-user">
                                        <input type="hidden" name="id" value="{{ $rowDetail["id"] }}">
                                        <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-primary btn-login" name="info-user" value="{{ __("web.capnhat") }}">
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push("styles")
    <link rel="stylesheet" href="@asset("assets/admin/vendor/libs/flatpickr/flatpickr.css")" />
@endpush
@push("scripts")
    <script src="@asset("assets/admin/vendor/libs/flatpickr/flatpickr.js")"></script>
    <script src="@asset("assets/admin/vendor/libs/flatpickr/vn.js")"></script>
    <script>
        const flatpickrDateTime = document.querySelector('#birthday');
        if (flatpickrDateTime) {
            flatpickrDateTime.flatpickr({
                enableTime: false,
                locale: "vn",
                dateFormat: 'd/m/Y',
                maxDate: 'today'
            });
        }
        if ($('.select-place').length) {
            $('body').on('change', '.select-place', function() {
                var id = $(this).val();
                var child = $(this).data('child');
                var level = parseInt($(this).data('level'));
                var table = $(this).data('table');

                if ($('#' + child).length) {
                    $.ajax({
                        url: 'place',
                        type: 'POST',
                        data: {
                            csrf_token: CSRF_TOKEN,
                            level: level,
                            id: id,
                            table: table
                        },
                        success: function(result) {
                            var op = "<option value='0'>" + @json(__('web.chondanhmuc')) + '</option>';

                            if (level == 0) {
                                $('#id_district').html(op);
                                $('#id_ward').html(op);
                            } else if (level == 1) {
                                $('#id_ward').html(op);
                            }
                            $('#' + child).html(result);
                        }
                    });
                }
                return false;
            });
        }
        $(document).on('change', '.custome-choose-file input', function(event) {
            var inputFiles = event.target.files;

            var parents = $(this).closest(".custome-choose-file");
            if (inputFiles && inputFiles[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    parents.find("img").attr('src', e.target.result);
                };
                reader.readAsDataURL(inputFiles[0]);
            }
        });
        $(document).ready(function() {
            $('.show-pass').click(function() {
                $(this).find('i').eq(0).toggleClass('fa-eye fa-eye-slash');
                var passwordField = $(this).siblings('input').eq(0);
                var fieldType = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', fieldType);
            });
        });
    </script>
@endpush
