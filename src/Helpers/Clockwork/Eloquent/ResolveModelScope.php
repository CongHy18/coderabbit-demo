<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */
 namespace NASANICORE\Helpers\Clockwork\Eloquent;

use NASANICORE\DatabaseCore\Eloquent\Builder;
use NASANICORE\DatabaseCore\Eloquent\Model;
use NASANICORE\DatabaseCore\Eloquent\Scope;
use NASANICORE\Helpers\Clockwork\Datasource\EloquentDataSource;

class ResolveModelScope implements Scope
{
	protected $dataSource;

	public function __construct(EloquentDataSource $dataSource)
	{
		$this->dataSource = $dataSource;
	}

	public function apply(Builder $builder, Model $model)
	{
		$this->dataSource->nextQueryModel = get_class($model);
	}
}
