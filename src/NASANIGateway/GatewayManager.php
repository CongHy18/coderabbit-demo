<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway;
use NASANICORE\NASANIGateway\Omnipay\GatewayFactory;
class GatewayManager
{
    protected $app;
    protected $gateways;
    protected $defaults;
    protected $factory;

    public function __construct($app, GatewayFactory $factory, $defaults = array())
    {
        $this->app = $app;
        $this->factory = $factory;
        $this->defaults = $defaults;
    }
    public function gateway($class = null)
    {
        $class = $class ?: $this->getDefaultGateway();
        if (!isset($this->gateways[$class])) {
            $gateway = $this->factory->create($class, null, $this->app['request']);
            $gateway->initialize($this->getConfig($class));
            $this->gateways[$class] = $gateway;
        }
        return $this->gateways[$class];
    }
    protected function getConfig($name)
    {
        return array_merge(
            $this->defaults,
            $this->app['config']->get('gateways.gateways.'.$name.'.options', [])
        );
    }
    public function getDefaultGateway()
    {
        return $this->app['config']['gateways.gateway'];
    }
    public function __call($method, $parameters)
    {
        return call_user_func_array([$this->gateway(), $method], $parameters);
    }
}