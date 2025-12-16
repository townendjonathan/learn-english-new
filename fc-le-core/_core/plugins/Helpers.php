<?php

class Helpers {
	
	public function __construct()
	{
		
	}
	
	/* ---------------------- */
	/* GENERAL DATA FUNCTIONS */
	/* ---------------------- */
	
	public static function prePrint($data, $exit = false)
	{
		echo '<pre>';
		print_r($data);
		echo '</pre>';
		if($exit)
		{
			exit;
		}
	}
	
	public static function url($full = false)
	{
		if(!$full)
		{
			return sprintf(
				"%s://%s",
				isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
				$_SERVER['SERVER_NAME']
			);
		}
		else
		{
			return sprintf(
				"%s://%s%s",
				isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
				$_SERVER['SERVER_NAME'],
				$_SERVER['REQUEST_URI']
			);
		}
	}
	
	public static function cleanSlug($string, $length = 150, $underscore = false)
	{
		$slug = trim($string);
		$slug = str_replace('--', '-', $slug);
		$slug = str_replace('  ', ' ', $slug);
		$slug = substr(preg_replace("/[^a-zA-Z0-9\s^-]/", "", str_replace(' ', '-', strtolower(strip_tags($slug)))), 0, $length);
		
		if($underscore)
		{
			$slug = str_replace('-', '_', $slug);
		}
		
		return $slug;
	}

	public static function serial64($data, $in = true)
	{
		if($in)
		{
			$data = base64_encode(serialize($data));
		}
		else
		{
			$data = unserialize(base64_decode($data));
		}
		
		return $data;
	}

	public static function reKeyArray($array, $key, $type = 'object')
	{
		$new = array();
		if($array)
		{
			foreach($array as $data)
			{
				if($type == 'object') { $new[$data->$key] = $data; }
				elseif($type == 'array') { $new[$data[$key]] = $data; }
			}
		}
		unset($array);
		return $new;
	}
	
	public static function buildMenuTree(array $elements, $parentID = 0)
	{
		$branch = array();
	
		foreach ($elements as $element) {
			if ($element->menu_item_parent == $parentID) {
				$children = self::buildMenuTree($elements, $element->ID);
				if ($children) {
					$element->children = $children;
				}
				$branch[] = $element;
			}
		}
	
		return $branch;
	}

	public static function parseSubMenu($children)
	{
		$sub_menu = array(); $has_columns = false; $column_keys = array('one', 'two', 'three');
		if($children)
		{
			foreach($children as $child)
			{
				if(isset($child->xfn) && $child->xfn == 'column-head')
				{ 
					$current_column_key = !isset($current_column_key) ? 0 : $current_column_key+1;
					if(!isset($column_keys[$current_column_key]))
					{
						$current_column_key = $current_column_key - 1;
					}
					$sub_menu[$column_keys[$current_column_key]] = $child;
					$sub_menu[$column_keys[$current_column_key]]->items = array();
					$has_columns = true;
				}
				elseif(isset($child->xfn) && $child->xfn == 'learn-more')
				{
					$sub_menu['learn-more'][] = $child;
				}
				else
				{
					if(isset($current_column_key)) 
					{
						$sub_menu[$column_keys[$current_column_key]]->items[] = $child;
					}
				}
			}

			if(!$has_columns)
			{
				$current_column_key = 0;
				$sub_menu[$column_keys[$current_column_key]] = array_shift($children);
				$sub_menu[$column_keys[$current_column_key]]->items = $children;
			}
		}
		
		return $sub_menu;
	}
	
	public static function buildCategoryTree(array $elements, $parentID = 0)
	{
		$branch = array();
	
		foreach ($elements as $element) {
			if ($element->parent == $parentID) {
				$children = self::buildCategoryTree($elements, $element->term_id);
				if ($children) {
					$element->children = $children;
				}
				$branch[] = $element;
			}
		}
	
		return $branch;
	}
	
	public static function buildPageTree(array $elements, $parentID = 0)
	{
		$branch = array();
	
		foreach ($elements as $element) {
			if ($element->post_parent == $parentID) {
				$children = self::buildPageTree($elements, $element->ID);
				if ($children) {
					$element->children = $children;
				}
				$branch[] = $element;
			}
		}
	
		return $branch;
	}

	public static function _e_postTreeToList(Array $tree = array())
	{
		echo '<ul>';
		foreach ($tree as $key => $post) {
			echo '<li><a href="'.get_permalink($post->ID).'" title="'.$post->post_title.'">'.$post->post_title.'</a></li>';

			if(isset($post->children) && is_array($post->children)) {
				self::_e_postTreeToList($post->children);
			}
		}
		echo '</ul>';
	}

	public static function partition($array, $chunk_size) 
	{
		$listlen = count($array);
		$partlen = floor($listlen / $chunk_size);
		$partrem = $listlen % $chunk_size;
		$partition = array();
		$mark = 0;
		for($px = 0; $px < $chunk_size; $px ++) {
			$incr = ($px < $partrem) ? $partlen + 1 : $partlen;
			$partition[$px] = array_slice($array, $mark, $incr);
			$mark += $incr;
		}
		return $partition;
	}

	public static function durationsToLength($lengths)
	{
		$seconds = 0;
		foreach($lengths as $length)
		{
			$split = explode(':', $length);
			$split_min = (int) $split[0]; $split_sec = (int) $split[1];

			if($split_min)
			{
				$seconds = $seconds + ($split_min * 60);
			}
			if($split_sec)
			{
				$seconds = $seconds + $split_sec;
			}
		}
		
		$get_minutes = floor($seconds / 60); 
		$get_seconds = $seconds - ($get_minutes * 60);
		$final_minutes = $get_minutes; $final_seconds = $get_seconds;
		
		return array(
			'all_seconds' => $seconds,
			'minutes' => $final_minutes,
			'seconds' => $final_seconds
		);
	}
	
	public static function getWords($sentence, $count = 10) 
	{
		preg_match("/(?:\w+(?:\W+|$)){0,$count}/", $sentence, $matches);
		return $matches[0];
	}
	
	public static function agoTime($date)
	{
		if(empty($date)) {
			return "No date provided";
		}
	 
		$periods         = array("second", "minute", "hour", "day", "week", "month", "year", "decade");
		$lengths         = array("60","60","24","7","4.35","12","10");
	 
		$now             = time();
		$unix_date         = strtotime($date);
	 
		   // check validity of date
		if(empty($unix_date)) {    
			return "Bad date";
		}
	 
		// is it future date or past date
		if($now > $unix_date) {    
			$difference     = $now - $unix_date;
			$tense         = "ago";
	 
		} else {
			$difference     = $unix_date - $now;
			$tense         = "from now";
		}
	 
		for($j = 0; $difference >= $lengths[$j] && $j < count($lengths)-1; $j++) {
			$difference /= $lengths[$j];
		}
	 
		$difference = round($difference);
	 
		if($difference != 1) {
			$periods[$j].= "s";
		}
		
		$agoTime = "$difference $periods[$j] {$tense}";
		
		if(!$difference)
		{
			$agoTime = "Just now";
		}
	 
		return $agoTime;
	}
	
	// Private array sort function for use with usort();
	public static function arrSort($x, $y)
	{
		global $sort_by; 
		
		if($sort_by[1] == 'asc') {
			if ( $x[$sort_by[0]] == $y[$sort_by[0]] )
				return 0;
			else if ( $x[$sort_by[0]] < $y[$sort_by[0]] )
				return -1;
			else
				return 1;	
		} else {
			if ( $x[$sort_by[0]] == $y[$sort_by[0]] )
				return 0;
			else if ( $x[$sort_by[0]] > $y[$sort_by[0]] )
				return -1;
			else
				return 1;
		}
	}
	
	public static function passwordValidate($password, $length = 8)
	{
		// Validate password strength
		$uppercase = preg_match('@[A-Z]@', $password);
		$lowercase = preg_match('@[a-z]@', $password);
		$number    = preg_match('@[0-9]@', $password);
		$specialChars = preg_match('@[^\w]@', $password);
		
		if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < $length) {
		    return false;
		} else {
		    return true;
		}
	}

	public static function emailToUsername($email)
	{
		$prefix = substr($email, 0, strrpos($email, '@'));
		
		$domain = substr($email, strpos($email, '@') + 1);
		$domainSplit = explode('.', $domain);
		$domain = array_shift($domainSplit);

		return sanitize_user($prefix.'_'.$domain);
	}

	public static function generateToken($advanced = false, $length = 6)
	{
		if($advanced)
		{
			$token = bin2hex(random_bytes(21));
		}
		else
		{
			$characters = str_shuffle("abcdefghijklmnopqrstuvwxyz023456789");
			$charLength = strlen($characters) - 1;
			$token = array();
			for($i=1; $i<=$length; $i++)
			{
				$token[] = strtoupper($characters[rand(0, $charLength)]);
			}
			$token = implode('', $token);
		}
		
		return $token;
	}

	public static function bytesToReadable($bytes)
	{
		if($bytes)
		{
			$i = floor(log($bytes, 1024));
			return round($bytes / pow(1024, $i), [0,0,2,2,3][$i]).['B','kB','MB','GB','TB'][$i];
		}
		return false;
	}

	public static function numberToWords($number)
	{
		if (($number < 0) || ($number > 999999999)) {
			throw new Exception("Number is out of range");
		}
 
		$Gn = floor($number / 1000000);
		/* Millions (giga) */
		$number -= $Gn * 1000000;
		$kn = floor($number / 1000);
		/* Thousands (kilo) */
		$number -= $kn * 1000;
		$Hn = floor($number / 100);
		/* Hundreds (hecto) */
		$number -= $Hn * 100;
		$Dn = floor($number / 10);
		/* Tens (deca) */
		$n = $number % 10;
		/* Ones */
 
		$res = "";
 
		if ($Gn) {
			$res .= self::numberToWords($Gn) .  "million";
		}
 
		if ($kn) {
			$res .= (empty($res) ? "" : " ") .self::numberToWords($kn) . " thousand";
		}
 
		if ($Hn) {
			$res .= (empty($res) ? "" : " ") .self::numberToWords($Hn) . " hundred";
		}
 
		$ones = array("", "one", "two", "three", "four", "five", "six", "seven", "eight", "nine", "ten", "eleven", "twelve", "thirteen", "fourteen", "fifteen", "sixteen", "seventeen", "eightteen", "nineteen");
		$tens = array("", "", "twenty", "thirty", "fourty", "fifty", "sixty", "seventy", "eigthy", "ninety");
 
		if ($Dn || $n) {
			if (!empty($res)) {
				$res .= " and ";
			}
 
			if ($Dn < 2) {
				$res .= $ones[$Dn * 10 + $n];
			} else {
				$res .= $tens[$Dn];
 
				if ($n) {
					$res .= "-" . $ones[$n];
				}
			}
		}
 
		if (empty($res)) {
			$res = "zero";
		}
 
		return $res;
	}
	
	public static function getImageMeta($image_id, $setWidth = false)
	{
		$metaData = array();
		$imageURL = wp_get_attachment_urL($image_id);
		$imageLinkSplit = explode('.', $imageURL);
		$imageExt = array_pop($imageLinkSplit);
		if($imageExt == 'svg')
		{
			$path = get_attached_file($image_id);
			$xml = file_get_contents($path);
			$xmlParse = simplexml_load_string($xml);
			$viewBox = (string) $xmlParse->attributes()->viewBox;
			$viewBoxSplit = explode(' ', $viewBox);
			
			$width = isset($viewBoxSplit[2]) && $viewBoxSplit[2] && is_numeric($viewBoxSplit[2]) ? $viewBoxSplit[2] : false;
			$height = isset($viewBoxSplit[3]) && $viewBoxSplit[3] && is_numeric($viewBoxSplit[3]) ? $viewBoxSplit[3] : false;

			if($width && $height)
			{
				$metaData['width'] = number_format($width, 0, '', '');
				$metaData['height'] = number_format($height, 0, '', '');

				if($setWidth)
				{
					$metaData['width'] = $setWidth;
					$ratio = $height / $width;
					$metaData['height'] = number_format($setWidth * $ratio, 0, '', '');
				}
			}
		}
		else
		{
			$metaData = wp_get_attachment_metadata($image_id);
		}

		$metaData['image_url'] = $imageURL;

		return $metaData;
	}

	/**
     * Convert classic WYSIWYG content into Gutenberg blocks.
     *
     * @param string $content HTML content from classic editor
     * @return string Serialized Gutenberg content
     */
    public static function convert_to_blocks(string $content): string
	{
		$content = self::preprocess_paragraphs($content);

		if (trim($content) === '') {
			return '';
		}

		$dom = new DOMDocument();

		// Use internal errors so libxml warnings don't break things
		libxml_use_internal_errors(true);

		// Keep this simple and compatible — do NOT pass NOIMPLIED/ NODEFDTD flags here
		$dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));

		libxml_clear_errors();

		// Try to get the body; if missing, fall back to the documentElement
		$body = $dom->getElementsByTagName('body')->item(0);
		if (!$body) {
			$body = $dom->documentElement;
			if (!$body) {
				return '';
			}
		}

		$blocks = self::parse_children($body);

		// ------------------------
		// Remove trailing empty paragraph blocks
		// ------------------------
		$last_index = count($blocks) - 1;

		while (
			$last_index >= 0 &&
			isset($blocks[$last_index]['blockName']) &&
			$blocks[$last_index]['blockName'] === 'core/paragraph'
		) {
			$candidate = $blocks[$last_index];

			// Prefer innerContent (array) when present, otherwise use innerHTML
			if (!empty($candidate['innerContent']) && is_array($candidate['innerContent'])) {
				$content_to_check = implode(' ', $candidate['innerContent']);
			} else {
				$content_to_check = $candidate['innerHTML'] ?? '';
			}

			// Strip tags and decode entities
			$content_to_check = strip_tags($content_to_check);
			$content_to_check = html_entity_decode($content_to_check, ENT_QUOTES | ENT_HTML5, 'UTF-8');

			// Remove common NBSP representations (UTF-8 bytes and variants)
			$content_to_check = str_replace("\xC2\xA0", '', $content_to_check); // UTF-8 NBSP
			$content_to_check = str_replace("\xA0", '', $content_to_check);     // other variant

			// Remove any remaining Unicode separator/control chars (including regular spaces)
			// then test emptiness
			$content_to_check = preg_replace('/[\p{C}\p{Zs}]+/u', '', $content_to_check);

			if (trim($content_to_check) === '') {
				array_pop($blocks);
				$last_index--;
				continue;
			}

			break; // not empty => stop removing
		}

		// Reindex blocks
		$blocks = array_values($blocks);

		return serialize_blocks($blocks);
	}

    /**
     * Preprocess text to wrap double line breaks with <p>,
     * but skip block-level tags like <ul>, <ol>, <h1-6>, <blockquote>
     */
    private static function preprocess_paragraphs(string $content): string {

		// Normalize line endings
		$content = str_replace(["\r\n", "\r"], "\n", $content);

		// Split into lines
		$lines = explode("\n", $content);

		$paragraphs = [];
		$current = [];

		foreach($lines as $line) {
			$trim = trim($line);

			// Blank line → paragraph boundary
			if($trim === '') {
				if(!empty($current)) {
					$paragraphs[] = implode(' ', $current);
					$current = [];
				}
				continue;
			}

			// If line contains a block-level element, flush current paragraph first
			if (preg_match('/<(\/)?(h[1-6]|ul|ol|li|blockquote|pre|img|figure|table|iframe)\b/i', $line)) {
				if(!empty($current)) {
					$paragraphs[] = implode(' ', $current);
					$current = [];
				}
				$paragraphs[] = $line;
				continue;
			}

			$current[] = $line;
		}

		// Flush remaining
		if(!empty($current)) {
			$paragraphs[] = implode(' ', $current);
		}

		// Wrap non-block segments
		$out = [];
		foreach($paragraphs as $p) {
			if (preg_match('/^\s*<((h[1-6])|ul|ol|blockquote|pre|img|figure|table|iframe)\b/i', $p)) {
				$out[] = $p; // block HTML left untouched
			} else {
				$out[] = '<p>'.$p.'</p>';
			}
		}

		return implode("\n", $out);
	}

    /**
     * Recursively parse child nodes and generate Gutenberg blocks.
     */
    private static function parse_children(DOMNode $node): array {
		$blocks = [];

		// Tags that must always be inline and NEVER create their own block
		$inline_tags = [
			'a', 'strong', 'b', 'em', 'i', 'u', 'span', 'small', 'sup', 'sub', 'code'
		];

		foreach ($node->childNodes as $child) {

			// ---------------------------------------
			// TEXT NODE
			// ---------------------------------------
			if ($child->nodeType === XML_TEXT_NODE) {
				$text = trim($child->textContent);

				if ($text !== '') {
					// Append to previous paragraph block if it exists
					if(!empty($blocks) && $blocks[count($blocks)-1]['blockName'] === 'core/paragraph') {
						$last = &$blocks[count($blocks)-1];
						$escaped = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
						$last['innerHTML'] = str_replace('</p>', $escaped.'</p>', $last['innerHTML']);
						$last['innerContent'][0] = $last['innerHTML'];
					} else {
						// Otherwise create a new paragraph block
						$blocks[] = self::create_paragraph_block(
							htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
						);
					}
				}

				continue;
			}

			// ---------------------------------------
			// ELEMENT NODE
			// ---------------------------------------
			if ($child->nodeType === XML_ELEMENT_NODE) {
				$tag = strtolower($child->nodeName);

				// ---------------------------------------
				// INLINE TAGS → merge into paragraph
				// ---------------------------------------
				if(in_array($tag, $inline_tags, true)) {
					$html = self::render_inline($child);

					if(!empty($blocks) && $blocks[count($blocks)-1]['blockName'] === 'core/paragraph') {
						$last = &$blocks[count($blocks)-1];
						$last['innerHTML'] = str_replace('</p>', $html.'</p>', $last['innerHTML']);
						$last['innerContent'][0] = $last['innerHTML'];
					} else {
						$blocks[] = self::create_paragraph_block($html);
					}

					continue;
				}

				// ---------------------------------------
				// BLOCK-LEVEL TAG HANDLERS
				// ---------------------------------------
				switch ($tag) {

					case 'p':
						$blocks[] = self::create_paragraph_block(self::render_inline($child));
						break;

					case 'h1': case 'h2': case 'h3':
					case 'h4': case 'h5': case 'h6':
						$level = intval(substr($tag, 1));
						$blocks[] = self::create_heading_block(self::render_inline($child), $level);
						break;

					case 'ul':
						if ($list = self::create_list_block($child, false)) {
							$blocks[] = $list;
						}
						break;

					case 'ol':
						if ($list = self::create_list_block($child, true)) {
							$blocks[] = $list;
						}
						break;

					case 'blockquote':
						$blocks[] = self::create_blockquote_block($child);
						break;

					case 'img':
						$blocks[] = self::create_image_block($child);
						break;

					case 'iframe':
						$blocks[] = self::create_embed_block($child);
						break;

					default:
						// ---------------------------------------
						// ANY OTHER BLOCK-LEVEL ELEMENT → recurse
						// ---------------------------------------
						$child_blocks = self::parse_children($child);
						if (!empty($child_blocks)) {
							$blocks = array_merge($blocks, $child_blocks);
						}
						break;
				}
			}
		}

		// Remove any trailing empty paragraphs (e.g. <p>&nbsp;</p>)
		$blocks = array_filter($blocks, function($b) {
			if ($b['blockName'] !== 'core/paragraph') return true;

			$text = html_entity_decode(strip_tags($b['innerHTML']));
			return trim($text) !== '';
		});

		// Reindex array
		$blocks = array_values($blocks);

		return $blocks;
	}

	/**
     * Render inline content (<strong>, <em>, <a>, etc.)
     */
    private static function render_inline(DOMNode $node): string {
		$html = '';
		foreach ($node->childNodes as $child) {
			if ($child->nodeType === XML_TEXT_NODE) {
				$html .= htmlspecialchars($child->textContent, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
			} elseif ($child->nodeType === XML_ELEMENT_NODE) {
				$tag = strtolower($child->nodeName);
				$inner = self::render_inline($child);

				switch ($tag) {
					case 'strong': case 'b':
						$html .= "<strong>$inner</strong>";
						break;
					case 'em': case 'i':
						$html .= "<em>$inner</em>";
						break;
					case 'a':
						$href = $child->getAttribute('href');
						$html .= "<a href=\"$href\">$inner</a>";
						break;
					case 'br':
						$html .= '<br>';
						break;
					default:
						$html .= $inner;
						break;
				}
			}
		}
		return $html;
	}

    /**
     * Paragraph block
     */
    public static function create_paragraph_block(string $text): array {
        return [
            'blockName' => 'core/paragraph',
            'attrs' => [],
            'innerBlocks' => [],
            'innerHTML' => "<p>$text</p>",
            'innerContent' => ["<p>$text</p>"],
        ];
    }

    /**
     * Heading block
     */
    public static function create_heading_block(string $text, int $level = 2): array {
        $level = max(1, min(6, $level));
        return [
            'blockName' => 'core/heading',
            'attrs' => ['level' => $level],
            'innerBlocks' => [],
            'innerHTML' => "<h$level class=\"wp-block-heading\">$text</h$level>",
            'innerContent' => ["<h$level class=\"wp-block-heading\">$text</h$level>"],
        ];
    }

    /**
     * Blockquote block
     */
    private static function create_blockquote_block(DOMNode $node): array {

		$inner_blocks = self::parse_children($node);

		// Build child HTML (Gutenberg expects raw HTML here)
		$children_html = [];
		foreach ($inner_blocks as $b) {
			$children_html[] = $b['innerHTML'];
		}

		return [
			'blockName'   => 'core/quote',
			'attrs'       => ['fontSize' => 'standard-text'],
			'innerBlocks' => $inner_blocks,

			// IMPORTANT: Only the opening tag belongs here
			'innerHTML'   => '<blockquote class="wp-block-quote has-standard-text-font-size">',

			// IMPORTANT: Gutenberg expects 3 elements:
			// 1. opening tag
			// 2. each child HTML
			// 3. closing tag
			'innerContent'=> array_merge(
				['<blockquote class="wp-block-quote has-standard-text-font-size">'],
				$children_html,
				['</blockquote>']
			)
		];
	}

	/**
	 * Embed block for <iframe>
	 */
	private static function create_embed_block(DOMElement $node): array {
    $src = $node->getAttribute('src') ?: '';
    $title = $node->getAttribute('title') ?: '';
    $width = $node->getAttribute('width') ?: '';
    $height = $node->getAttribute('height') ?: '';

    $iframe_html = '<iframe class="std-video" src="' . htmlspecialchars($src) . '"'
                 . ($title ? ' title="' . htmlspecialchars($title) . '"' : '')
                 . ($width ? ' width="' . intval($width) . '"' : '')
                 . ($height ? ' height="' . intval($height) . '"' : '')
                 . ' frameborder="0" allowfullscreen></iframe>';

    return [
        'blockName'    => 'core/html',
        'attrs'        => [],
        'innerBlocks'  => [],
        'innerHTML'    => $iframe_html,
        'innerContent' => [$iframe_html],
    ];
}

	private static function create_image_block(DOMElement $node): array
	{
		$src = $node->getAttribute('src') ?: '';
		$alt = $node->getAttribute('alt') ?: '';
		$width = $node->getAttribute('width') ?: '';
		$height = $node->getAttribute('height') ?: '';

		// Replace old domain with current site domain
		if ($src !== '') {
			// 1. Replace old domain with current site domain
			$current_domain = home_url();
			$src = preg_replace('#^https?://[^/]+#i', $current_domain, $src);

			// 2. Convert old /app/uploads/... to /wp-content/uploads/...
			$src = preg_replace('#/app/uploads/#i', '/wp-content/uploads/', $src);

			// 3. Strip old image size suffixes (e.g. -173x173)
			$src = preg_replace('/-\d+x\d+(?=\.\w+$)/', '', $src);
		}

		// Build <img> HTML
		$img_html = '<figure class="wp-block-image"><img src="' . htmlspecialchars($src) . '"';
		if ($alt !== '') $img_html .= ' alt="' . htmlspecialchars($alt) . '"';
		if ($width !== '') $img_html .= ' width="' . intval($width) . '"';
		if ($height !== '') $img_html .= ' height="' . intval($height) . '"';
		$img_html .= ' /></figure>';

		return [
			'blockName'    => 'core/image',
			'attrs'        => [
				'url' => $src,
				'alt' => $alt,
				'width' => $width ? intval($width) : null,
				'height' => $height ? intval($height) : null,
			],
			'innerBlocks'  => [],
			'innerHTML'    => $img_html,
			'innerContent' => [$img_html],
		];
	}

    /**
     * List block (supports nested lists)
     */
    private static function create_list_block(DOMNode $listNode, bool $ordered = false): ?array {
		$list_items = [];

		foreach ($listNode->childNodes as $li) {
			if (strtolower($li->nodeName) === 'li') {
				// Get the raw HTML inside <li> without adding extra <p>
				$inner_html = '';
				foreach ($li->childNodes as $child) {
					$inner_html .= $li->ownerDocument->saveHTML($child);
				}
				$inner_html = trim($inner_html);

				// If empty, use textContent
				if ($inner_html === '') {
					$inner_html = htmlspecialchars(trim($li->textContent));
				}

				$list_items[] = [
					'blockName' => 'core/list-item',
					'attrs' => [],
					'innerBlocks' => [],
					'innerHTML' => "<li>$inner_html</li>",
					'innerContent' => ["<li>$inner_html</li>"],
				];
			}
		}

		if (empty($list_items)) return null;

		$tag = $ordered ? 'ol' : 'ul';
		$inner_html = "<$tag class=\"wp-block-list\">";
		foreach ($list_items as $item) {
			$inner_html .= '<!-- wp:list-item -->' . $item['innerHTML'] . '<!-- /wp:list-item -->';
		}
		$inner_html .= "</$tag>";

		return [
			'blockName' => 'core/list',
			'attrs' => ['ordered' => $ordered],
			'innerBlocks' => $list_items,
			'innerHTML' => $inner_html,
			'innerContent' => [$inner_html],
		];
	}

	/**
	 * Attach breadcrumb hierarchies to page results.
	 *
	 * @param array $results Array of WP_Post objects.
	 * @return array Updated array of WP_Post objects with ->breadcrumb added (if page).
	 */
	public static function attach_page_breadcrumbs($results) {
		if(empty($results)) return $results;

		$page_ids = [];
		$parent_ids = [];

		// Step 1: Collect pages with parents
		foreach($results as $r) {
			if($r->post_type === 'page' && !empty($r->post_parent)) {
				$page_ids[] = (int)$r->ID;
				$parent_ids[] = (int)$r->post_parent;
			}
		}

		if(empty($page_ids)) return $results;

		// Step 2: Iteratively collect all ancestor IDs
		$all_ids = $page_ids;
		$checked = [];

		do {
			$missing_parents = array_diff($parent_ids, $checked);
			if(empty($missing_parents)) break;

			$parents = get_posts([
				'post_type' => 'page',
				'post__in' => $missing_parents,
				'posts_per_page' => -1,
			]);

			$checked = array_merge($checked, $missing_parents);

			foreach($parents as $p) {
				$all_ids[] = $p->ID;
				if($p->post_parent) $parent_ids[] = (int)$p->post_parent;
			}
		} while(!empty($missing_parents));

		// Step 3: Load all relevant pages into memory
		$all_pages = get_posts([
			'post_type' => 'page',
			'post__in' => array_unique($all_ids),
			'posts_per_page' => -1,
		]);

		$page_map = [];
		foreach($all_pages as $p) {
			$page_map[$p->ID] = $p;
		}

		// Step 4: Build ancestry breadcrumb (excluding current page)
		foreach($results as &$r) {
			if($r->post_type !== 'page' || empty($r->post_parent)) continue;

			$breadcrumb = [];
			$current_id = (int)$r->post_parent;

			while($current_id && isset($page_map[$current_id])) {
				$current = $page_map[$current_id];

				array_unshift($breadcrumb, [
					'ID' => $current->ID,
					'title' => get_the_title($current),
					'url' => get_permalink($current),
				]);

				$current_id = (int)$current->post_parent;
			}

			$r->breadcrumb = $breadcrumb;
		}

		return $results;
	}

	public static function is_external_url($url)
	{
		if (empty($url)) {
			return false;
		}

		// Parse the URL
		$url_parts = parse_url($url);
		if (!isset($url_parts['host'])) {
			// Relative URLs are internal
			return false;
		}

		// Get the current site host
		$current_host = parse_url(home_url(), PHP_URL_HOST);

		// Compare hosts (case-insensitive)
		return strcasecmp($url_parts['host'], $current_host) !== 0;
	}

	public static function getYoutubeCode($url) {
		// Patterns for different URL formats
		$patterns = [
			// Standard watch URL: youtube.com/watch?v=VIDEO_ID
			'/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
			// Shortened youtu.be URL: youtu.be/VIDEO_ID
			'/youtu\.be\/([a-zA-Z0-9_-]{11})/',
			// Shorts URL: youtube.com/shorts/VIDEO_ID
			'/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
			// Embed URL: youtube.com/embed/VIDEO_ID
			'/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
		];

		foreach ($patterns as $pattern) {
			if (preg_match($pattern, $url, $matches)) {
				return $matches[1]; // The captured video ID
			}
		}

		// If no match is found, return null
		return null;
	}

	/**
	 * Extract the first meaningful "line" from WYSIWYG (classic editor) HTML content.
	 * - Skips leading images/empty wrappers/&nbsp;
	 * - Works even when the first text isn't inside a <p>
	 * - Returns plain text
	 */
	public static function extract_first_line_from_wysiwyg( string $content ): string {
		$content = trim( (string) $content );
		if ( $content === '' ) {
			return '';
		}

		// Normalize common WP junk
		$content = preg_replace( '/\xC2\xA0|&nbsp;/u', ' ', $content ); // NBSP to space
		$content = do_shortcode( $content ); // optional: remove if you don't want shortcodes expanded

		// Ensure WP paragraph formatting exists where it can
		$content = wpautop( $content );

		// Remove blocks that are "not a line of text"
		$content = preg_replace( '#<(script|style)[^>]*>.*?</\1>#si', '', $content );
		$content = preg_replace( '#<figure[^>]*>.*?</figure>#si', '', $content );
		$content = preg_replace( '#<img\b[^>]*>#i', '', $content );

		// Now split into candidate "lines" by block boundaries
		$parts = preg_split(
			'#</(?:p|div|h[1-6]|li|blockquote)>|<br\s*/?>#i',
			$content
		);

		foreach ( $parts as $part ) {
			$text = trim( wp_strip_all_tags( $part ) );

			// Skip empty / divider-like lines (e.g. ________)
			if ( $text === '' ) {
				continue;
			}
			if ( preg_match( '/^_+$/', $text ) ) {
				continue;
			}

			// Collapse whitespace and return
			$text = preg_replace( '/\s+/u', ' ', $text );
			return $text;
		}

		return '';
	}
}