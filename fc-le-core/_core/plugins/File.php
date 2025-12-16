<?php
	
	// File Management Class
	
	class File {
		
		const MAX_SIZE = 52428800; // 50MB
		
		// Form File Error Index
		public static $file_errors = array(0 => 'Success',
										   1 => 'File size exceeds limit',
										   2 => 'File size exceeds limit',
										   3 => 'File upload interupted',
										   4 => 'File missing',
										   6 => 'No temp directory',
										   7 => 'File upload failed',
										   8 => 'File upload stopped');
		
		// Image MIME Type Index
		public static $image_types = array('image/jpg',
										   'image/jpeg',
										   'image/pjpeg',
										   'image/gif',
										   'image/png');
		
		
		public static $mime_types = array(	"audio/basic" => "au",
											"video/avi" => "avi",
											"video/x-msvideo" => "avi",
											"image/bmp" => "bmp",
											"application/x-bzip2" => "bz2",
											"text/css" => "css",
											"application/msword" => "doc",
											"application/vnd.openxmlformats-officedocument.wordprocessingml.document" => "docx",
											"image/gif" => "gif",
											"application/x-gzip" => "gz",
											"text/html" => "html",
											"image/jpeg" => "jpg",
											"audio/x-midi" => "midi",
											"audio/mpeg" => "mp3",
											"video/mpeg" => "mpeg",
											"application/pdf" => "pdf",
											"image/png" => "png",
											"application/vnd.ms-powerpoint" => "ppt",
											"video/quicktime" => "qt",
											"audio/x-pn-realaudio" => "ra",
											"audio/vnd.rn-realaudio" => "ra",
											"audio/x-pn-realaudio" => "ra",
											"audio/vnd.rn-realaudio" => "ra",
											"application/rdf" => "rdf",
											"application/rdf+xml" => "rdf",
											"application/rtf" => "rtf",
											"application/x-shockwave-flash" => "swf",
											"application/x-tar" => "tar.gz",
											"application/x-tar" => "tar",
											"image/tiff" => "tiff",
											"text/tab-separated-values" => "tsv",
											"text/csv" => "csv",
											"text/plain" => "txt",
											"audio/x-wav" => "wav",
											"application/vnd.ms-excel" => "xls",
											"application/octet-stream" => "xls",
											"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" => "xlsx",
											"application/xml" => "xml",
											"application/zip" => "zip",
											"application/x-compressed-zip" => "zip");
											
		public static $friend_mime = array(	"audio/basic" => "Audio",
											"video/avi" => "Video",
											"video/x-msvideo" => "Video",
											"image/bmp" => "Image",
											"application/x-bzip2" => "Application",
											"text/css" => "Text",
											"application/msword" => "Word",
											"application/vnd.openxmlformats-officedocument.wordprocessingml.document" => "Word",
											"image/gif" => "Image",
											"application/x-gzip" => "Application",
											"text/html" => "HTML",
											"image/jpeg" => "Image",
											"audio/x-midi" => "Audio",
											"audio/mpeg" => "Audio",
											"video/mpeg" => "Audio",
											"application/pdf" => "PDF",
											"image/png" => "Image",
											"application/vnd.ms-powerpoint" => "Powerpoint",
											"video/quicktime" => "Video",
											"audio/x-pn-realaudio" => "Audio",
											"audio/vnd.rn-realaudio" => "Audio",
											"audio/x-pn-realaudio" => "Audio",
											"audio/vnd.rn-realaudio" => "Audio",
											"application/rdf" => "Application",
											"application/rdf+xml" => "Application",
											"application/rtf" => "Text",
											"application/x-shockwave-flash" => "Application",
											"application/x-tar" => "Zipped",
											"application/x-tar" => "Zipped",
											"image/tiff" => "Image",
											"text/tab-separated-values" => "Spreadsheet",
											"text/csv" => "Spreadsheet",
											"text/plain" => "Text",
											"audio/x-wav" => "Audio",
											"application/vnd.ms-excel" => "Excel",
											"application/octet-stream" => "Excel",
											"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" => "Excel",
											"application/xml" => "XML",
											"application/zip" => "Zipped",
											"application/x-compressed-zip" => "Zipped");
		
				
		public static function validateFile($file, $accepted = array())
		{
			$return = array('success'=>false, 'file'=>$file, 'error'=>false);
			
			if($file['error'])
			{
				$return['error'] = "There was a problem processing file \"".$file['name']."\": ".self::fileError($error);
				return $return;
			}
			if(is_uploaded_file($file['tmp_name']))
			{
				if(self::isAllowedMime($file['type']) && (!$accepted || ($accepted && in_array($file['type'], $accepted))))
				{
					if($file['size'] > 0 && $file['size'] <= self::MAX_SIZE)
					{
						$return['success'] = true;
						$return['file'] = $file;
						return $return;
					}
					else
					{
						$return['error'] = "The file \"".$file['name']."\" exceeds the maximum allowed upload size.";
						return $return;
					}
				}
				else
				{
					$return['error'] = "The file \"".$file['name']."\" does not match our supported file types";
					return $return;
				}
			}
			else
			{
				$return['error'] = "We could not validate the origin of the file \"".$file['name']."\"";
				return $return;
			}
		}

		public static function storeUploadedFile($file, $destination, $new_name = false)
		{
			$return = array('success'=>false, 'file'=>false, 'error'=>false);
			
			if($file['error'])
			{
				$return['error'] = "There was a problem processing file \"{$file[name]}\": ".self::fileError($file['error']);
				return $return;
			}
			if(is_uploaded_file($file['tmp_name']))
			{
				if(self::isAllowedMime($file['type']))
				{
				
					if(!is_dir($destination))
					{
						mkdir($destination, 0755);
					}
					
					if(is_dir($destination))
					{
						if(!$new_name)
						{
							$extension = self::extFromMime($file['type']);
							$new_name = strtotime('now').'-'.rand(10000, 99999).'.'.$extension;
							$new_name = self::safeFileName($new_name, $destination);
						}
						
						if(move_uploaded_file($file['tmp_name'], $destination.$new_name))
						{
							$return = array('success'=>true, 'location'=>$destination, 'file'=>$new_name, 'error'=>false);
							return $return;
						}
						else
						{
							$return['error'] = "The destination folder is locked. \"{$file[name]}\" was not uploaded";
							return $return;
						}
					}
					else
					{
						$return['error'] = "The destination folder does not exist. \"{$file[name]}\" was not uploaded";
						return $return;
					}
				}
				else
				{
					$return['error'] = "The file \"{$file[name]}\" does not match our supported file types";
					return $return;
				}
			}
			else
			{
				$return['error'] = "We could not validate the origin of the file \"{$file[name]}\"";
				return $return;
			}
		}
		
		// Checks if an image file
		public static function isImageFile($filetype) {
			if(in_array($filetype, self::$image_types)) {
				return true;	
			} else {
				return false;
			}
		}
		
		public static function isAllowedMime($filetype) {
			if(isset(self::$mime_types[$filetype])) {
				return true;	
			} else {
				return false;
			}
		}
		
		public static function extFromMime($filetype) {
			if(isset(self::$mime_types[$filetype])) {
				return self::$mime_types[$filetype];
			} else {
				return false;
			}
		}

		public static function friendlyFromMime($filetype) {
			if(isset(self::$friend_mime[$filetype])) {
				return self::$friend_mime[$filetype];
			} else {
				return false;
			}
		}
		
		// returns form file error from set index
		public static function fileError($error_code) {
			return self::$file_errors[$error_code];	
		}

		public static function safeFileName($file_name, $destination)
		{
			$ext = pathinfo($file_name, PATHINFO_EXTENSION);
			
			$file_name = str_replace('.'.$ext, '', $file_name);			
			$file_name = preg_replace("/[^a-zA-Z0-9.-]/", "", $file_name);
			
			if(file_exists($destination.$file_name.'.'.$ext))
			{
				$count = 1;
				$count_name = $file_name.'('.$count.')'; 
				while(file_exists($destination.$count_name.'.'.$ext))
				{
					$count++;
					$count_name = $file_name.'('.$count.')'; 
				}
				
				$file_name = $count_name;
			}
			
			return $file_name.'.'.$ext;
		}
		
		// Formats bytes into relevant macro value
		public static function formatBytes($bytes, $precision = 2) { 
			$units = array('B', 'KB', 'MB', 'GB', 'TB'); 
		
			$bytes = max($bytes, 0); 
			$pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
			$pow = min($pow, count($units) - 1); 
		
			// Uncomment one of the following alternatives
			// $bytes /= pow(1024, $pow);
			$bytes /= (1 << (10 * $pow)); 
		
			return round($bytes, $precision) . ' ' . $units[$pow]; 
		}
		
		public static function parseCSV($file)
		{
			$handle = fopen($file, 'r');
			if($handle)
			{
				$data = fgetcsv($handle);
				$keys = array();
				foreach($data as $key => $val)
				{
					if($val)
					{
						$keys[Theme::cleanSlug($val, 150, true)] = $key;
					}
				}
				
				$lines = array();
				while($data = fgetcsv($handle))
				{
					
					$line = new stdClass();
					foreach($data as $key => $value)
					{
						$nice_key = array_search($key, $keys);
						if($nice_key)
						{
							$line->$nice_key = $value;
						}
					}
					if($line)
					{
						$lines[] = $line;
					}
				}
				
				fclose($handle);
				
				return array('keys'=>$keys, 'lines'=>$lines);
			}
			else
			{
				return false;
			}
		}
		
		public static function getUploadMaxSize() {
			static $max_size = -1;
			
			if ($max_size < 0) {
				// Start with post_max_size.
				$post_max_size = self::parse_size(ini_get('post_max_size'));
				if ($post_max_size > 0) {
					$max_size = $post_max_size;
				}
			
				// If upload_max_size is less, then reduce. Except if upload_max_size is
				// zero, which indicates no limit.
				$upload_max = self::parse_size(ini_get('upload_max_filesize'));
				if ($upload_max > 0 && $upload_max < $max_size) {
					$max_size = $upload_max;
				}
			}
			return $max_size;
		}
		
		public static function parse_size($size) {
			$unit = preg_replace('/[^bkmgtpezy]/i', '', $size); // Remove the non-unit characters from the size.
			$size = preg_replace('/[^0-9\.]/', '', $size); // Remove the non-numeric characters from the size.
			if ($unit) {
				// Find the position of the unit in the ordered string which is the power of magnitude to multiply a kilobyte by.
				return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
			} else {
				return round($size);
			}
		}
	}

?>