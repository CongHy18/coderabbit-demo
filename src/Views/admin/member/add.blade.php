@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <div class="app-ecommerce" x-data="$store.changePassword">
            <form class="validation-form" novalidate="" method="post" action="{{ url('member.save') . (request()->query('action') == 'changepass' ? '?changepass=1' : '') }}" enctype="multipart/form-data">
                <div class="btn-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                    <div class="d-flex align-content-center flex-wrap gap-2">

                        <div class="d-flex gap-2">
                            @if (!empty(request()->query('action')) || empty($item['id']))
                                <button :class="(($store.changePassword.changePass.newpassword.trim() === '' || !$store.changePassword.isValidLength($store.changePassword.changePass.newpassword) || !$store.changePassword.hasSpecialCharacter($store.changePassword.changePass.newpassword) || !$store.changePassword.hasLowerAndUpperCase($store.changePassword.changePass.newpassword) || !doPasswordsMatch)) ? 'disabled' : ''" type="submit" class="btn btn-success submit-check waves-effect"><i class="ti ti-device-floppy mr-2"></i> {{ __('admin.luu') }}</button>
                            @else
                                <button :class="(!$store.changePassword.isEdit && ($store.changePassword.changePass.newpassword.trim() === '' || !$store.changePassword.isValidLength($store.changePassword.changePass.newpassword) || !$store.changePassword.hasSpecialCharacter($store.changePassword.changePass.newpassword) || !$store.changePassword.hasLowerAndUpperCase($store.changePassword.changePass.newpassword) || !doPasswordsMatch)) ? 'disabled' : ''" type="submit" class="btn btn-success submit-check waves-effect"><i class="ti ti-device-floppy mr-2"></i> {{ __('admin.luu') }}</button>
                            @endif
                            <button type="reset" class="btn btn-primary"><i class="ti ti-repeat mr-2"></i> {{ __('admin.lamlai') }}</button>
                            <button class="btn btn-danger"><i class="ti ti-logout mr-2"></i> {{ __('admin.thoat') }}</button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @if (empty(request()->query('action')) || empty($item['id']))
                        <div class="col-12 col-lg-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('admin.cpnhtthongtintaikhoan') }}</h3>
                                </div>
                                <div class="card-body card-article">
                                    <div class="row">
                                        <div class="form-group col-4" x-data="{ isFocused: false }">
                                            <label class="form-label" for="username">{{ __('admin.taikhoan') }} <span class="text-danger">*</span></label>
                                            <input x-on:focus="isFocused = true;
                                               let parentElement = $event.target.parentElement.parentElement.querySelector('.text-danger');
                                               if (parentElement) parentElement.classList.add('d-none')" type="text" class="form-control text-sm" {{ !empty($item['username']) ? 'disabled' : '' }} required name="username" id="name" placeholder="{{ __('admin.taikhoan2') }}" value="{{ oldvalue('username') ?? ($item['username'] ?? '') }}">
                                            <div class="invalid-feedback">{{ __('admin.vuilongnhptaikhoan') }}</div>
                                            @error('username')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-4">
                                            <label class="form-label" for="phone">{{ __('admin.sdinthoai') }} <span class="text-danger">*</span></label>
                                            <input x-on:focus="isFocused = true;
                                               let parentElement = $event.target.parentElement.parentElement.querySelector('.text-danger');
                                               if (parentElement) parentElement.classList.add('d-none')" type="text" class="form-control text-sm" required name="phone" id="name" placeholder="{{ __('admin.sdinthoai2') }}" value="{{ oldvalue('phone') ?? ($item['phone'] ?? '') }}">
                                            <div class="invalid-feedback">{{ __('admin.vuilongnhpsdinthoai') }}</div>
                                            @error('phone')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-4">
                                            @if (!empty($item['id']))
                                                <label class="form-label w-100"></label>
                                                <a href="{{ url('member.edit', null, ['action' => 'changepass', 'id' => $item['id']]) }}" class="btn btn-primary w-100"><i class="fa-solid fa-lock mr-2"></i> {{ __('admin.cpnhtlaimtkhu') }}</a>
                                            @endif
                                        </div>
                                        <div class="form-group col-4" x-data="{ isFocused: false }">
                                            <label class="form-label" for="fullname">{{ __('admin.hoten') }} <span class="text-danger">*</span></label>
                                            <input x-on:focus="isFocused = true;
                                               let parentElement = $event.target.parentElement.parentElement.querySelector('.text-danger');
                                               if (parentElement) parentElement.classList.add('d-none')" type="text" class="form-control text-sm" required name="fullname" id="fullname" placeholder="{{ __('admin.hoten2') }}" value="{{ oldvalue('fullname') ?? ($item['fullname'] ?? '') }}">
                                            <div class="invalid-feedback">{{ __('admin.vuilongnhphoten') }}</div>
                                            @error('fullname')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-4">
                                            <label class="form-label" for="email">Email:</label>
                                            <input type="text" class="form-control text-sm" name="email" id="email" placeholder="Email" value="{{ oldvalue('email') ?? ($item['email'] ?? '') }}">
                                            @error('email')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-4">
                                            <label class="form-label" for="address">{{ __('admin.diachi') }}</label>
                                            <input type="text" class="form-control text-sm" name="address" id="address" placeholder="{{ __('admin.diachi2') }}" value="{{ oldvalue('address') ?? ($item['address'] ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (!empty(request()->query('action')) || empty($item['id']))
                        <div class="col-12 col-lg-12 mt-2">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('admin.cpnhtmtkhu') }}</h3>
                                </div>

                                <div class="card-body card-article">
                                    <div class="row">
                                        <div class="form-group col-6 form-password-toggle">
                                            <label class="form-label" for="basic-default-password">{{ __('admin.mtkhu') }}</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" @input="$store.changePassword.changePass.newpassword = $store.changePassword.removeVietnamese($store.changePassword.changePass.newpassword)" x-model="changePass.newpassword" name="password" {{ empty($item['id']) ? 'required' : '' }} value="" id="basic-default-password" class="form-control" placeholder="············" aria-describedby="basic-default-password3">
                                                <span class="input-group-text cursor-pointer pe-0" @click="generateRandomPassword()"><i class="ti ti-arrows-shuffle" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="bottom" title="{{ __('admin.taomatkhaungaunhien') }}"></i></span>
                                                <span class="input-group-text cursor-pointer" id="basic-default-password3"><i class="ti ti-eye-off"></i></span>
                                            </div>
                                        </div>
                                        <div class="form-group col-6 form-password-toggle" x-data="{ isFocused: false }">
                                            <label class="form-label" for="basic-default-password1">{{ __('admin.nhplaimtkhu') }}</label>
                                            <div class="input-group input-group-merge">
                                                <input x-on:focus="isFocused = true;
                                                   let parentElement = $event.target.parentElement.parentElement.querySelector('.text-danger');
                                                   if (parentElement) parentElement.classList.add('d-none')" @input="$store.changePassword.changePass.renewpassword = $store.changePassword.removeVietnamese($store.changePassword.changePass.renewpassword)" x-model="$store.changePassword.changePass.renewpassword" type="password" name="re-password" value="" {{ empty($item['id']) ? 'required' : '' }} id="basic-default-password1" class="form-control" placeholder="············" aria-describedby="basic-default-password4">
                                                <span class="input-group-text cursor-pointer" id="basic-default-password4"><i class="ti ti-eye-off"></i></span>
                                            </div>
                                            @error('re-password')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <h6>{{ __('admin.yeucuvmtkhu') }}</h6>
                                            <ul class="mb-0 ps-3">
                                                <li class="mb-1 text-gray-950/60 dark:text-[#b6bee3]" :class="{ 'text-gray-950/60 dark:text-[#b6bee3]': !$store.changePassword.isValidLength($store.changePassword.changePass.newpassword), 'text-green-500': isValidLength($store.changePassword.changePass.newpassword) }">{{ __('admin.daitithiu5kytcangnhiucangtt') }}</li>
                                                <li class="text-gray-950/60 dark:text-[#b6bee3]" :class="{ 'text-gray-950/60 dark:text-[#b6bee3]': !$store.changePassword.doPasswordsMatch, 'text-green-500': $store.changePassword.doPasswordsMatch }">{{ __('admin.nhplaimtkhukhongchinhxac') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="btn-footer d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                    <div class="d-flex align-content-center flex-wrap gap-2">
                        <div class="d-flex gap-2">
                            @if (!empty(request()->query('action')) || empty($item['id']))
                                <button :class="(($store.changePassword.changePass.newpassword.trim() === '' || !$store.changePassword.isValidLength($store.changePassword.changePass.newpassword) || !doPasswordsMatch)) ? 'disabled' : ''" type="submit" class="btn btn-success waves-effect submit-check"><i class="ti ti-device-floppy mr-2"></i> {{ __('admin.luu') }}</button>
                            @else
                                <button :class="(!$store.changePassword.isEdit && ($store.changePassword.changePass.newpassword.trim() === '' || !$store.changePassword.isValidLength($store.changePassword.changePass.newpassword) || !doPasswordsMatch)) ? 'disabled' : ''" type="submit" class="btn btn-success waves-effect submit-check"><i class="ti ti-device-floppy mr-2"></i> {{ __('admin.luu') }}</button>
                            @endif
                            <button type="reset" class="btn btn-primary"><i class="ti ti-repeat mr-2"></i> {{ __('admin.lamlai') }}</button>
                            <button class="btn btn-danger"><i class="ti ti-logout mr-2"></i> {{ __('admin.thoat') }}</button>
                            <input type="hidden" name="id" value="{{ $item['id'] ?? 0 }}">
                            <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@pushonce('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('changePassword', {
                changePass: {
                    newpassword: '',
                    renewpassword: ''
                },
                isEdit: {{ !empty($item['id']) ? 'true' : 'false' }},
                get isValidLength() {
                    return password => password.length >= 5;
                },
                get hasSpecialCharacter() {
                    return password => /[!@#$%^&*(),.?":{}|<>]/.test(password);
                },
                get hasLowerAndUpperCase() {
                    return password => /[a-z]/.test(password) && /[A-Z]/.test(password);
                },
                get doPasswordsMatch() {
                    return (this.changePass.newpassword === this.changePass.renewpassword) && this.changePass.newpassword !== '' && this.changePass.renewpassword !== '';
                },
                removeVietnamese(str) {
                    const vietnameseMap = {
                        'à': 'a',
                        'á': 'a',
                        'ạ': 'a',
                        'ả': 'a',
                        'ã': 'a',
                        'â': 'a',
                        'ầ': 'a',
                        'ấ': 'a',
                        'ậ': 'a',
                        'ẩ': 'a',
                        'ẫ': 'a',
                        'ă': 'a',
                        'ằ': 'a',
                        'ắ': 'a',
                        'ặ': 'a',
                        'ẳ': 'a',
                        'ẵ': 'a',
                        'è': 'e',
                        'é': 'e',
                        'ẹ': 'e',
                        'ẻ': 'e',
                        'ẽ': 'e',
                        'ê': 'e',
                        'ề': 'e',
                        'ế': 'e',
                        'ệ': 'e',
                        'ể': 'e',
                        'ễ': 'e',
                        'ì': 'i',
                        'í': 'i',
                        'ị': 'i',
                        'ỉ': 'i',
                        'ĩ': 'i',
                        'ò': 'o',
                        'ó': 'o',
                        'ọ': 'o',
                        'ỏ': 'o',
                        'õ': 'o',
                        'ô': 'o',
                        'ồ': 'o',
                        'ố': 'o',
                        'ộ': 'o',
                        'ổ': 'o',
                        'ỗ': 'o',
                        'ơ': 'o',
                        'ờ': 'o',
                        'ớ': 'o',
                        'ợ': 'o',
                        'ở': 'o',
                        'ỡ': 'o',
                        'ù': 'u',
                        'ú': 'u',
                        'ụ': 'u',
                        'ủ': 'u',
                        'ũ': 'u',
                        'ư': 'u',
                        'ừ': 'u',
                        'ứ': 'u',
                        'ự': 'u',
                        'ử': 'u',
                        'ữ': 'u',
                        'ỳ': 'y',
                        'ý': 'y',
                        'ỵ': 'y',
                        'ỷ': 'y',
                        'ỹ': 'y',
                        'đ': 'd',
                        'À': 'A',
                        'Á': 'A',
                        'Ạ': 'A',
                        'Ả': 'A',
                        'Ã': 'A',
                        'Â': 'A',
                        'Ầ': 'A',
                        'Ấ': 'A',
                        'Ậ': 'A',
                        'Ẩ': 'A',
                        'Ẫ': 'A',
                        'Ă': 'A',
                        'Ằ': 'A',
                        'Ắ': 'A',
                        'Ặ': 'A',
                        'Ẳ': 'A',
                        'Ẵ': 'A',
                        'È': 'E',
                        'É': 'E',
                        'Ẹ': 'E',
                        'Ẻ': 'E',
                        'Ẽ': 'E',
                        'Ê': 'E',
                        'Ề': 'E',
                        'Ế': 'E',
                        'Ệ': 'E',
                        'Ể': 'E',
                        'Ễ': 'E',
                        'Ì': 'I',
                        'Í': 'I',
                        'Ị': 'I',
                        'Ỉ': 'I',
                        'Ĩ': 'I',
                        'Ò': 'O',
                        'Ó': 'O',
                        'Ọ': 'O',
                        'Ỏ': 'O',
                        'Õ': 'O',
                        'Ô': 'O',
                        'Ồ': 'O',
                        'Ố': 'O',
                        'Ộ': 'O',
                        'Ổ': 'O',
                        'Ỗ': 'O',
                        'Ơ': 'O',
                        'Ờ': 'O',
                        'Ớ': 'O',
                        'Ợ': 'O',
                        'Ở': 'O',
                        'Ỡ': 'O',
                        'Ù': 'U',
                        'Ú': 'U',
                        'Ụ': 'U',
                        'Ủ': 'U',
                        'Ũ': 'U',
                        'Ư': 'U',
                        'Ừ': 'U',
                        'Ứ': 'U',
                        'Ự': 'U',
                        'Ử': 'U',
                        'Ữ': 'U',
                        'Ỳ': 'Y',
                        'Ý': 'Y',
                        'Ỵ': 'Y',
                        'Ỷ': 'Y',
                        'Ỹ': 'Y',
                        'Đ': 'D'
                    };
                    return str.split('').map(char => vietnameseMap[char] || char).join('');
                },
                generateRandomPassword(length = 12) {
                    const lowerCaseLetters = 'abcdefhiklmnorstuvwxz';
                    const upperCaseLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                    const specialCharacters = '!@#$%';
                    const allCharacters = lowerCaseLetters + upperCaseLetters + specialCharacters + '0123456789';
                    let password = '';
                    password += lowerCaseLetters[Math.floor(Math.random() * lowerCaseLetters.length)];
                    password += upperCaseLetters[Math.floor(Math.random() * upperCaseLetters.length)];
                    password += specialCharacters[Math.floor(Math.random() * specialCharacters.length)];
                    for (let i = password.length; i < length; i++) {
                        password += allCharacters[Math.floor(Math.random() * allCharacters.length)];
                    }
                    return this.shuffleString(password);
                },
                shuffleString(str) {
                    const array = str.split('');
                    for (let i = array.length - 1; i > 0; i--) {
                        const j = Math.floor(Math.random() * (i + 1));
                        [array[i], array[j]] = [array[j], array[i]];
                    }
                    this.changePass.newpassword = this.changePass.renewpassword = array.join('');
                }
            })
        })
    </script>
@endpushonce
