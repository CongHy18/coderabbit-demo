<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\Facade;

use NASANICORE\Core\Support\Facades\Facade;

/**
 * @method static void dispatch(string $event, array $payload = [])
 * @method static void addEventListener(string $event, \Closure $callback)
 * @static string EVENT_FINISH
 * @see \NASANICORE\Core\Routing\EventHandler
 */
final class EventHandler extends Facade
{
    
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'event_handler';
    }
}
