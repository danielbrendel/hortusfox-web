<?php

/**
 * Class Error404Controller
 * 
 * Serve error 404 page
 */
class Error404Controller extends BaseController {
	const INDEX_LAYOUT = 'layout/layout';

	/**
	 * Perform base initialization
	 * 
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct(self::INDEX_LAYOUT);
	}

	/**
	 * Handles special case: $404
	 * 
	 * @param Asatru\Controller\ControllerArg $request
	 * @return Asatru\View\ViewHandler|Asatru\View\RedirectHandler
	 */
	public function index($request)
	{
		if (!UserModel::getAuthUser()) {
			return redirect('/');
		}

		return parent::view(['content', 'error/404'], [
			'user' => UserModel::getAuthUser()
		]);
	}
}