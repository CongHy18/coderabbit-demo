<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */
 namespace NASANICORE\Helpers\Clockwork;

use NASANICORE\Core\Support\Facades\Facade as FacadesFacade;

// Clockwork facade
class Facade extends FacadesFacade
{
	protected static function getFacadeAccessor() { return 'clockwork'; }
}
