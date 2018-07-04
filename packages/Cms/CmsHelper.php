<?php
namespace Czone\Cms;

class CmsHelper{

	public static function listFiles($path, $output = ''){
		$output .= '<ul>';
		if($handle = opendir($path)) {
			while (false !== ($filename = readdir($handle))) {
				if ( is_dir( $path.'/'.$filename ) && $filename != '..' && $filename != '.') {
					$output .= '<li>Folder: ' . basename( $filename );
					$output .= static::listFiles( $path.'/'.$filename, $output );
					$output .= '</li>';
				} elseif ( stristr( basename( $filename ), '.blade.php' ) ) {
					$output .= '<li>File: ' . basename( $filename ) . '</li>';
				}
			}
		}
		closedir($handle);
		 $output .='</ul>';
		 return $output;
	}

	public static function getBladeTree()
	{
		$path = resource_path('views/bs3');
		$dirs = \File::allFiles($path);

		$output = '<ul>';

		$tmpOutPut = '';
		$count = 0;


		foreach ($dirs as $dir)
		{
			$relPathName = $dir->getRelativePathname();
			if(strstr($relPathName, '.blade.php'))
			{
				$tmpOutPut .= '<li class="text-nowrap">
								<a href="'.route('files.edit', ['file' => $path.DIRECTORY_SEPARATOR.$relPathName]).'">'.basename($path.DIRECTORY_SEPARATOR.$relPathName).'</a>
								<div class="text-muted">'.$relPathName.'</div>
								</li>';
				$count++;
			}
		}
		$output .= '<li><h4>Total Theme Files: '.$count.'</h4></li>';
		$output .= $tmpOutPut;
		$output .= '</ul>';

		return $output;
	}
}