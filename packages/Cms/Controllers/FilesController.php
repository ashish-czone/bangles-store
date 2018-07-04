<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 29/5/18
 * Time: 5:30 PM
 */

namespace Czone\Cms\Controllers;


use App\Http\Controllers\Controller;
use Czone\Cms\CmsConstants;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Symfony\Component\Finder\Exception\AccessDeniedException;


class FilesController extends Controller {

	use ValidatesRequests;

	private function checkAccess()
	{
		if(!\Auth::user()->hasPermission(CmsConstants::PERM_FILES_EDIT)) {
			throw new AccessDeniedException('Unauthorized Access');
		}
	}


	public function index()
	{
		$this->checkAccess();
		return view('cms::file_manager.index');
	}

	public function edit(Request $request)
	{
		$this->checkAccess();

		if(!$request->input('file'))
		{
			throw new CustomLogicException('File is required');
		}


		if(!file_exists($request->input('file')) || !strstr($request->input('file'), '.blade.php'))
		{
			throw new CustomLogicException('File may have one of these problems, not exists, not a blade file, not accessible');
		}

		return view('cms::file_manager.index');
	}

	public function save(Request $request)
	{
		$this->checkAccess();

		$rules = [
			'file'      => 'required',
			'content'   => 'required'
		];

		$this->validate($request, $rules);

		if(!file_exists($request->input('file')) || !strstr($request->input('file'), '.blade.php'))
		{
			throw new CustomLogicException('File may have one of these problems, not exists, not a blade file, not accessible');
		}


		\File::put($request->input('file'), $request->input('content'));

		return redirect()->back()->with('success', 'File Saved');
	}
}