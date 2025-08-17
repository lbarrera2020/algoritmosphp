<?php

namespace App;

class AssetManager
{
    private static $basePath = '/assets/';
    
    /**
     * Obtiene la ruta completa de un archivo CSS
     * 
     * @param string $filename Nombre del archivo CSS
     * @return string Ruta completa del archivo
     */
    public static function css(string $filename): string
    {
        return self::$basePath . 'css/' . $filename;
    }
    
    /**
     * Obtiene la ruta completa de un archivo JS
     * 
     * @param string $filename Nombre del archivo JS
     * @return string Ruta completa del archivo
     */
    public static function js(string $filename): string
    {
        return self::$basePath . 'js/' . $filename;
    }
    
    /**
     * Genera el tag HTML para incluir un archivo CSS
     * 
     * @param string $filename Nombre del archivo CSS
     * @return string Tag HTML completo
     */
    public static function includeCss(string $filename): string
    {
        $path = self::css($filename);
        return "<link rel=\"stylesheet\" href=\"{$path}\">";
    }
    
    /**
     * Genera el tag HTML para incluir un archivo JS
     * 
     * @param string $filename Nombre del archivo JS
     * @return string Tag HTML completo
     */
    public static function includeJs(string $filename): string
    {
        $path = self::js($filename);
        return "<script src=\"{$path}\"></script>";
    }
    
    /**
     * Configura la ruta base de los assets
     * 
     * @param string $path Nueva ruta base
     */
    public static function setBasePath(string $path): void
    {
        self::$basePath = rtrim($path, '/') . '/';
    }
}
