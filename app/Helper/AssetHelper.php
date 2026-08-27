<?php

namespace Kanboard\Helper;

use Kanboard\Core\Base;

/**
 * Asset Helper
 *
 * @package helper
 * @author  Frederic Guillot
 */
class AssetHelper extends Base
{
    /**
     * Add a Javascript asset
     *
     * @param  string $filename Filename
     * @param  bool   $async
     * @return string
     */
    public function js($filename, $async = false)
    {
        $dir = dirname(__DIR__, 2);
        $filepath = $dir.'/'.$filename;
        return '<script '.($async ? 'async' : '').' defer type="text/javascript" src="'.$this->helper->url->dir().$filename.'?'.filemtime($filepath).'"></script>';
    }

    /**
     * Add a stylesheet asset
     *
     * @param  string   $filename   Filename
     * @param  boolean  $is_file    Add file timestamp
     * @param  string   $media      Media
     * @return string
     */
    public function css($filename, $is_file = true, $media = 'screen')
    {
        $dir = dirname(__DIR__, 2);
        $filepath = $dir.'/'.$filename;
        return '<link rel="stylesheet" href="'.$this->helper->url->dir().$filename.($is_file ? '?'.filemtime($filepath) : '').'" media="'.$media.'">';
    }

    /**
     * Inline a stylesheet asset into the document
     *
     * Removes a blocking fetch from the critical rendering path. Relative
     * url() references are rewritten to absolute paths since the inlined
     * rules no longer resolve against the stylesheet's directory.
     *
     * @param  string $filename Filename
     * @return string
     */
    public function inlineCss($filename)
    {
        $dir = dirname(__DIR__, 2);
        $css = file_get_contents($dir.'/'.$filename);
        $base = $this->helper->url->dir().dirname($filename).'/';

        $css = preg_replace_callback('/url\((["\']?)(?!["\']?(?:data:|https?:|\/))([^)"\']+)\1\)/', function ($matches) use ($base) {
            $path = $base.$matches[2];
            while (strpos($path, '/../') !== false) {
                $path = preg_replace('#[^/]+/\.\./#', '', $path, 1);
            }
            return 'url('.$matches[1].$path.$matches[1].')';
        }, $css);

        return '<style>'.$css.'</style>';
    }

    /**
     * Get custom css
     *
     * @access public
     * @return string
     */
    public function customCss()
    {
        if ($this->configModel->get('application_stylesheet')) {
            return '<style>'.$this->configModel->get('application_stylesheet').'</style>';
        }

        return '';
    }

    /**
     * Get CSS for task colors
     *
     * @access public
     * @return string
     */
    public function colorCss()
    {
        return '<style>'.$this->colorModel->getCss().'</style>';
    }
}
