<?php

class pluginTinymce extends Plugin
{

	private $loadOnController = array(
		'new-content',
		'edit-content'
	);

	public function init()
	{
		$this->dbFields = array(
			// Enhanced toolbar with 3 rows for comprehensive editing
			'toolbar1' => 'undo redo | formatselect fontselect fontsizeselect | bold italic underline strikethrough | forecolor backcolor',
			'toolbar2' => 'alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | blockquote hr | subscript superscript | removeformat',
			'toolbar3' => 'link unlink anchor | image media table charmap emoticons | codesample insertdatetime | searchreplace visualblocks visualchars | code fullscreen preview print | help',
			
			// Comprehensive plugin list - 30+ features enabled
			'plugins' => 'code autolink image link pagebreak advlist lists textpattern table anchor charmap codesample emoticons fullscreen help hr insertdatetime media nonbreaking preview print searchreplace visualblocks visualchars wordcount autoresize autosave directionality imagetools quickbars template visualchars',
			
			// Expanded code sample languages
			'codesampleLanguages' => 'HTML/XML markup|JavaScript javascript|CSS css|PHP php|Python python|Java java|C c|C# csharp|C++ cpp|Ruby ruby|Go go|Rust rust|TypeScript typescript|JSON json|SQL sql|Bash bash|Shell shell|PowerShell powershell|Perl perl|Swift swift|Kotlin kotlin|Scala scala|R r|YAML yaml|Markdown markdown',
			
			// Font families for font selector
			'fontFormats' => 'Arial=arial,helvetica,sans-serif; Times New Roman=times new roman,times,serif; Courier New=courier new,courier,monospace; Georgia=georgia,serif; Verdana=verdana,sans-serif; Tahoma=tahoma,sans-serif; Trebuchet MS=trebuchet ms,sans-serif; Comic Sans MS=comic sans ms,cursive; Impact=impact,sans-serif; Palatino=palatino,serif',
			
			// Font sizes for font size selector
			'fontSizes' => '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt 20pt 22pt 24pt 26pt 28pt 36pt 48pt 72pt',
			
			// Auto-save interval in seconds
			'autosaveInterval' => '30',
			
			// Enable/disable feature groups
			'enableAdvancedFormatting' => true,
			'enableMediaEmbedding' => true,
			'enableCodeHighlighting' => true,
			'enableProductivityTools' => true,
			'enableImageEditing' => true,
			
			// Custom color palette
			'colorPalette' => '#000000 #434343 #666666 #999999 #b7b7b7 #cccccc #d9d9d9 #efefef #f3f3f3 #ffffff #980000 #ff0000 #ff9900 #ffff00 #00ff00 #00ffff #4a86e8 #0000ff #9900ff #ff00ff #e6b8af #f4cccc #fce5cd #fff2cc #d9ead3 #d0e0e3 #c9daf8 #cfe2f3 #d9d2e9 #ead1dc #dd7e6b #ea9999 #f9cb9c #ffe599 #b6d7a8 #a2c4c9 #a4c2f4 #9fc5e8 #b4a7d6 #d5a6bd #cc4125 #e06666 #f6b26b #ffd966 #93c47d #76a5af #6d9eeb #6fa8dc #8e7cc3 #c27ba0 #a61c00 #cc0000 #e69138 #f1c232 #6aa84f #45818e #3c78d8 #3d85c6 #674ea7 #a64d79 #85200c #990000 #b45f06 #bf9000 #38761d #134f5c #1155cc #0b5394 #351c75 #741b47 #5b0f00 #660000 #783f04 #7f6000 #274e13 #0c343d #1c4587 #073763 #20124d #4c1130'
		);
	}

	public function form()
	{
		global $L;

		$html  = '<div class="alert alert-primary" role="alert">';
		$html .= $this->description();
		$html .= '</div>';

		// Toolbar Configuration Section
		$html .= '<h5 class="mt-4 mb-3">Toolbar Configuration</h5>';
		
		$html .= '<div>';
		$html .= '<label>' . $L->get('toolbar-main') . '</label>';
		$html .= '<input name="toolbar1" id="jstoolbar1" type="text" dir="auto" value="' . $this->getValue('toolbar1') . '">';
		$html .= '<span class="tip">Main formatting toolbar (top row)</span>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('toolbar-paragraph') . '</label>';
		$html .= '<input name="toolbar2" id="jstoolbar2" type="text" dir="auto" value="' . $this->getValue('toolbar2') . '">';
		$html .= '<span class="tip">Paragraph & alignment toolbar (middle row)</span>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('toolbar-insert') . '</label>';
		$html .= '<input name="toolbar3" id="jstoolbar3" type="text" dir="auto" value="' . $this->getValue('toolbar3') . '">';
		$html .= '<span class="tip">Insert & tools toolbar (bottom row)</span>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('Plugins') . '</label>';
		$html .= '<input name="plugins" id="jsplugins" type="text" dir="auto" value="' . $this->getValue('plugins') . '">';
		$html .= '<span class="tip">Space-separated list of TinyMCE plugins to enable</span>';
		$html .= '</div>';

		// Font Configuration Section
		$html .= '<h5 class="mt-4 mb-3">Font Configuration</h5>';
		
		$html .= '<div>';
		$html .= '<label>' . $L->get('font-families') . '</label>';
		$html .= '<textarea name="fontFormats" id="jsFontFormats" rows="3" dir="auto">' . $this->getValue('fontFormats') . '</textarea>';
		$html .= '<span class="tip">Font families for the font selector (Format: Name=font-family,fallback)</span>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('font-sizes') . '</label>';
		$html .= '<input name="fontSizes" id="jsFontSizes" type="text" dir="auto" value="' . $this->getValue('fontSizes') . '">';
		$html .= '<span class="tip">Available font sizes (space-separated)</span>';
		$html .= '</div>';

		// Code Sample Configuration
		if (strpos($this->getValue('plugins'), 'codesample') !== false) {
			$html .= '<h5 class="mt-4 mb-3">Code Highlighting</h5>';
			$html .= '<div>';
			$html .= '<label>' . $L->get('codesample-languages') . '</label>';
			$html .= '<textarea name="codesampleLanguages" id="jsCodesampleLanguages" rows="3" dir="auto">' . $this->getValue('codesampleLanguages') . '</textarea>';
			$html .= '<span class="tip">' . $L->get('codesample-supported-laguages') . '</span>';
			$html .= '</div>';
		}

		// Color Configuration
		$html .= '<h5 class="mt-4 mb-3">Color Palette</h5>';
		$html .= '<div>';
		$html .= '<label>' . $L->get('custom-colors') . '</label>';
		$html .= '<textarea name="colorPalette" id="jsColorPalette" rows="3" dir="auto">' . $this->getValue('colorPalette') . '</textarea>';
		$html .= '<span class="tip">Custom color palette (space-separated hex colors)</span>';
		$html .= '</div>';

		// Auto-save Configuration
		if (strpos($this->getValue('plugins'), 'autosave') !== false) {
			$html .= '<h5 class="mt-4 mb-3">Auto-save Settings</h5>';
			$html .= '<div>';
			$html .= '<label>' . $L->get('autosave-interval') . '</label>';
			$html .= '<input name="autosaveInterval" id="jsAutosaveInterval" type="number" min="10" max="300" value="' . $this->getValue('autosaveInterval') . '">';
			$html .= '<span class="tip">Auto-save interval in seconds (10-300)</span>';
			$html .= '</div>';
		}

		// Feature Toggles Section
		$html .= '<h5 class="mt-4 mb-3">Feature Groups</h5>';
		$html .= '<div class="alert alert-info" role="alert">';
		$html .= 'Enable or disable feature groups. Changes require updating the plugins field above.';
		$html .= '</div>';

		return $html;
	}

	public function adminHead()
	{
		// Load the plugin only in the controllers setted in $this->loadOnController
		if (!in_array($GLOBALS['ADMIN_CONTROLLER'], $this->loadOnController)) {
			return false;
		}
		$html  = '<link rel="stylesheet" type="text/css" href="' . $this->htmlPath() . 'css/tinymce_toolbar.css">' . PHP_EOL;
		$html .= '<script src="' . $this->htmlPath() . 'tinymce/tinymce.min.js?version=' . $this->version() . '"></script>';
		return $html;
	}

	public function adminBodyEnd()
	{
		global $L;

		// Load the plugin only in the controllers setted in $this->loadOnController
		if (!in_array($GLOBALS['ADMIN_CONTROLLER'], $this->loadOnController)) {
			return false;
		}

		$toolbar1 = $this->getValue('toolbar1');
		$toolbar2 = $this->getValue('toolbar2');
		$toolbar3 = $this->getValue('toolbar3');
		$content_css = $this->htmlPath() . 'css/tinymce_content.css';
		$plugins = $this->getValue('plugins');
		$version = $this->version();
		
		// Font configuration
		$fontFormats = $this->getValue('fontFormats');
		$fontSizes = $this->getValue('fontSizes');
		
		// Color palette configuration
		$colorPalette = $this->getValue('colorPalette');
		
		// Auto-save configuration
		$autosaveInterval = $this->getValue('autosaveInterval');

		// Code sample configuration
		$codesampleConfig = '';
		if (strpos($this->getValue('plugins'), 'codesample') !== false) {
			$codesampleLanguages = explode("|", $this->getValue('codesampleLanguages'));
			foreach ($codesampleLanguages as $codesampleLang) {
				$values = explode(" ", $codesampleLang);
				if (count($values) >= 2) {
					$codesampleConfig .= "{ text: '" . $values[0] . "', value: '" . $values[1] . "' },";
				}
			}
		}

		$lang = 'en';
		if (file_exists($this->phpPath() . 'tinymce' . DS . 'langs' . DS . $L->currentLanguage() . '.js')) {
			$lang = $L->currentLanguage();
		} elseif (file_exists($this->phpPath() . 'tinymce' . DS . 'langs' . DS . $L->currentLanguageShortVersion() . '.js')) {
			$lang = $L->currentLanguageShortVersion();
		}

		if (IMAGE_RELATIVE_TO_ABSOLUTE) {
			$document_base_url = 'document_base_url: "' . DOMAIN_UPLOADS . '",';
		} else {
			$document_base_url = '';
		}

		$html = <<<EOF
<script>

	// Insert an image in the editor at the cursor position
	// Function required for Bludit
	function editorInsertMedia(filename) {
		tinymce.activeEditor.insertContent("<img src=\""+filename+"\" alt=\"\">");
	}

	// Insert a linked image in the editor at the cursor position
	// Function required for Bludit
	function editorInsertLinkedMedia(filename, link) {
		tinymce.activeEditor.insertContent("<a href=\""+link+"\"><img src=\""+filename+"\" alt=\"\"></a>");
	}

	// Returns the content of the editor
	// Function required for Bludit
	function editorGetContent() {
		return tinymce.get('jseditor').getContent();
	}

	tinymce.init({
		selector: "#jseditor",
		auto_focus: "jseditor",
		element_format : "html",
		entity_encoding : "raw",
		skin: "oxide",
		schema: "html5",
		statusbar: true,
		menubar: false,
		branding: false,
		browser_spellcheck: true,
		pagebreak_separator: PAGE_BREAK,
		paste_as_text: true,
		remove_script_host: false,
		convert_urls: true,
		relative_urls: false,
		valid_elements: "*[*]",
		cache_suffix: "?version=$version",
		$document_base_url
		
		// Plugin configuration
		plugins: ["$plugins"],
		
		// Enhanced 3-row toolbar
		toolbar1: "$toolbar1",
		toolbar2: "$toolbar2",
		toolbar3: "$toolbar3",
		
		// Language
		language: "$lang",
		
		// Content styling
		content_css: "$content_css",
		
		// Font configuration
		font_formats: "$fontFormats",
		fontsize_formats: "$fontSizes",
		
		// Color palette
		color_map: [
EOF;

		// Parse and add color palette
		if (!empty($colorPalette)) {
			$colors = explode(' ', $colorPalette);
			foreach ($colors as $color) {
				$color = trim($color);
				if (!empty($color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
					$html .= "\n\t\t\t\"" . strtoupper($color) . "\", \"" . strtoupper($color) . "\",";
				}
			}
		}

		$html .= <<<EOF

		],
		
		// Code sample configuration
		codesample_languages: [$codesampleConfig],
		
		// Auto-save configuration
		autosave_interval: "{$autosaveInterval}s",
		autosave_prefix: "bludit-autosave-{path}{query}-{id}-",
		autosave_restore_when_empty: true,
		autosave_retention: "30m",
		
		// Auto-resize configuration
		min_height: 400,
		
		// Image tools configuration
		imagetools_toolbar: "rotateleft rotateright | flipv fliph | editimage imageoptions",
		
		// Quick bars configuration
		quickbars_selection_toolbar: "bold italic | quicklink h2 h3 blockquote",
		quickbars_insert_toolbar: "quickimage quicktable",
		
		// Template configuration
		templates: [
			{
				title: 'Simple Paragraph',
				description: 'A simple paragraph with placeholder text',
				content: '<p>Your content here...</p>'
			},
			{
				title: 'Two Columns',
				description: 'Two column layout using table',
				content: '<table style="width: 100%;"><tr><td style="width: 50%; padding: 10px; vertical-align: top;">Column 1 content</td><td style="width: 50%; padding: 10px; vertical-align: top;">Column 2 content</td></tr></table>'
			},
			{
				title: 'Code Block',
				description: 'Pre-formatted code block',
				content: '<pre><code>// Your code here</code></pre>'
			},
			{
				title: 'Call to Action',
				description: 'CTA box with centered text',
				content: '<div style="background: #f0f0f0; padding: 20px; text-align: center; border-radius: 5px;"><h3>Call to Action</h3><p>Your message here</p><p><a href="#">Learn More</a></p></div>'
			}
		],
		
		// Media configuration
		media_live_embeds: true,
		
		// Advanced list configuration
		advlist_bullet_styles: "default,circle,square",
		advlist_number_styles: "default,lower-alpha,lower-roman,upper-alpha,upper-roman",
		
		// Table configuration
		table_toolbar: "tableprops tabledelete | tableinsertrowbefore tableinsertrowafter tabledeleterow | tableinsertcolbefore tableinsertcolafter tabledeletecol",
		table_appearance_options: true,
		table_grid: true,
		table_resize_bars: true,
		table_default_styles: {
			width: '100%'
		},
		
		// Accessibility
		a11y_advanced_options: true,
		
		// Context menu
		contextmenu: "link image table",
		
		// Paste configuration
		paste_data_images: true,
		paste_webkit_styles: "all",
		paste_merge_formats: true,
		
		// Link configuration
		link_context_toolbar: true,
		link_title: false,
		target_list: [
			{text: 'Same window', value: ''},
			{text: 'New window', value: '_blank'}
		],
		
		// Image configuration
		image_advtab: true,
		image_caption: true,
		image_title: true,
		
		// Visual aids
		visualblocks_default_state: false,
		visualchars_default_state: false,
		
		// Emoticons
		emoticons_database: 'emojiimages',
		
		// Help
		help_tabs: [
			'shortcuts',
			'keyboardnav',
			'plugins',
			'versions'
		]
	});

</script>
EOF;
		return $html;
	}
}
