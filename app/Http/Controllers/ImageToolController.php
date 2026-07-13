<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageToolController extends Controller
{
    protected $manager;
    
    public function __construct()
    {
        // Check if GD extension is loaded
        if (!extension_loaded('gd') && !extension_loaded('imagick')) {
            \Log::error('Image extension check failed', [
                'gd_loaded' => extension_loaded('gd'),
                'imagick_loaded' => extension_loaded('imagick'),
                'loaded_extensions' => get_loaded_extensions(),
                'php_version' => PHP_VERSION,
                'php_ini' => php_ini_loaded_file(),
            ]);
            throw new \Exception('GD or Imagick extension is required but not enabled. Please enable GD extension in your php.ini file.');
        }
        
        // Initialize ImageManager with GD driver
        try {
            $this->manager = new ImageManager(new Driver());
        } catch (\Exception $e) {
            \Log::error('ImageManager initialization failed', [
                'error' => $e->getMessage(),
                'gd_loaded' => extension_loaded('gd'),
            ]);
            throw new \Exception('Failed to initialize image manager: ' . $e->getMessage());
        }
    }
    
    public function compressImage(Request $request)
    {
        // Increase memory limit for large images
        ini_set('memory_limit', '1024M');
        
        // Debug logging
        \Log::info('compressImage called', [
            'has_image' => $request->hasFile('image'),
            'quality' => $request->input('quality'),
            'all_input' => $request->all(),
        ]);
        
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB max
            'quality' => 'required|integer|min:1|max:100',
        ]);

        try {
            $uploadedFile = $request->file('image');
            $image = $this->manager->read($uploadedFile);
            $quality = (int) $request->input('quality', 80);
            
            // Get original size
            $originalSize = $uploadedFile->getSize();
            
            // Encode with quality
            $encoded = $image->toJpeg($quality);
            
            // Get compressed size
            $compressedSize = strlen($encoded);
            
            // Calculate savings
            $savings = (($originalSize - $compressedSize) / $originalSize) * 100;
            
            return response()->json([
                'success' => true,
                'original_size' => $originalSize,
                'compressed_size' => $compressedSize,
                'savings_percent' => round($savings, 2),
                'image' => base64_encode($encoded),
                'mime_type' => $uploadedFile->getMimeType(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Image compression failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Image compression failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resizeImage(Request $request)
    {
        // Increase memory limit for large images
        ini_set('memory_limit', '1024M');
        
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'width' => 'required|integer|min:1',
            'height' => 'required|integer|min:1',
            'maintain_ratio' => 'boolean',
        ]);

        try {
            $uploadedFile = $request->file('image');
            $image = $this->manager->read($uploadedFile);
            $width = (int) $request->input('width');
            $height = (int) $request->input('height');
            $maintainRatio = $request->boolean('maintain_ratio', true);

            if ($maintainRatio) {
                $image->scale(width: $width, height: $height);
            } else {
                $image->resize($width, $height);
            }

            // Encode with quality to reduce memory usage
            $mimeType = $uploadedFile->getMimeType();
            if (str_contains($mimeType, 'jpeg') || str_contains($mimeType, 'jpg')) {
                $encoded = $image->toJpeg(85);
            } elseif (str_contains($mimeType, 'png')) {
                $encoded = $image->toPng();
            } elseif (str_contains($mimeType, 'webp')) {
                $encoded = $image->toWebp(85);
            } else {
                $encoded = $image->encode();
            }

            return response()->json([
                'success' => true,
                'width' => $image->width(),
                'height' => $image->height(),
                'image' => base64_encode($encoded),
                'mime_type' => $mimeType,
            ]);
        } catch (\Exception $e) {
            \Log::error('Image resize failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Image resize failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function convertImage(Request $request)
    {
        // Increase memory limit for large images
        ini_set('memory_limit', '1024M');
        
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'format' => 'required|in:jpg,png,webp',
        ]);

        try {
            $uploadedFile = $request->file('image');
            $image = $this->manager->read($uploadedFile);
            $format = $request->input('format');
            
            // Convert format
            switch ($format) {
                case 'jpg':
                    $encoded = $image->toJpeg(90);
                    break;
                case 'png':
                    $encoded = $image->toPng();
                    break;
                case 'webp':
                    $encoded = $image->toWebp(90);
                    break;
                default:
                    $encoded = $image->encode();
            }

            return response()->json([
                'success' => true,
                'format' => $format,
                'size' => strlen($encoded),
                'image' => base64_encode($encoded),
                'mime_type' => 'image/' . $format,
            ]);
        } catch (\Exception $e) {
            \Log::error('Image conversion failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Image conversion failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cropImage(Request $request)
    {
        // Increase memory limit for large images
        ini_set('memory_limit', '1024M');
        
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'x' => 'required|integer',
            'y' => 'required|integer',
            'width' => 'required|integer|min:1',
            'height' => 'required|integer|min:1',
        ]);

        try {
            $uploadedFile = $request->file('image');
            $image = $this->manager->read($uploadedFile);
            
            $image->crop(
                (int) $request->input('width'),
                (int) $request->input('height'),
                (int) $request->input('x'),
                (int) $request->input('y')
            );

            $encoded = $image->encode();

            return response()->json([
                'success' => true,
                'width' => $image->width(),
                'height' => $image->height(),
                'image' => base64_encode($encoded),
                'mime_type' => $uploadedFile->getMimeType(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Image crop failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Image crop failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addWatermark(Request $request)
    {
        // Increase memory limit for large images
        ini_set('memory_limit', '1024M');
        
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'watermark_text' => 'required|string|max:255',
            'position' => 'required|in:top-left,top-center,top-right,center-left,center,center-right,bottom-left,bottom-center,bottom-right',
            'opacity' => 'required|integer|min:10|max:100',
            'font_size' => 'required|integer|min:12|max:72',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        try {
            $uploadedFile = $request->file('image');
            $image = $this->manager->read($uploadedFile);
            $text = $request->input('watermark_text');
            $position = $request->input('position');
            $opacity = (int) $request->input('opacity', 50);
            $fontSize = (int) $request->input('font_size', 24);
            $color = $request->input('color', '#ffffff');
            
            // Calculate position based on image dimensions
            $width = $image->width();
            $height = $image->height();
            $padding = 20;
            
            // Remove # from color if present
            $colorHex = ltrim($color, '#');
            
            // Convert hex color to RGB
            $r = hexdec(substr($colorHex, 0, 2));
            $g = hexdec(substr($colorHex, 2, 2));
            $b = hexdec(substr($colorHex, 4, 2));
            
            // Get GD core from Intervention Image
            $core = $image->core()->native();
            
            // Calculate alpha for GD (0-127, where 0 is opaque and 127 is transparent)
            $alpha = (int) ((100 - $opacity) * 127 / 100);
            
            // Allocate color with alpha
            $textColor = imagecolorallocatealpha($core, $r, $g, $b, $alpha);
            
            // Enable alpha blending
            imagealphablending($core, true);
            
            // Try to use system fonts or create watermark using imagescale
            // For Windows, common font locations
            $possibleFonts = [
                'C:/Windows/Fonts/arial.ttf',
                'C:/Windows/Fonts/Arial.ttf',
                'C:/Windows/Fonts/verdana.ttf',
                'C:/Windows/Fonts/Verdana.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
                '/System/Library/Fonts/Helvetica.ttc',
            ];
            
            $fontPath = null;
            foreach ($possibleFonts as $font) {
                if (file_exists($font)) {
                    $fontPath = $font;
                    break;
                }
            }
            
            if ($fontPath) {
                // Use TrueType font for scalable text
                $bbox = imagettfbbox($fontSize, 0, $fontPath, $text);
                $textWidth = abs($bbox[4] - $bbox[0]);
                $textHeight = abs($bbox[5] - $bbox[1]);
                
                // Position mapping
                $positions = [
                    'top-left' => ['x' => $padding, 'y' => $padding + $textHeight],
                    'top-center' => ['x' => ($width - $textWidth) / 2, 'y' => $padding + $textHeight],
                    'top-right' => ['x' => $width - $padding - $textWidth, 'y' => $padding + $textHeight],
                    'center-left' => ['x' => $padding, 'y' => ($height + $textHeight) / 2],
                    'center' => ['x' => ($width - $textWidth) / 2, 'y' => ($height + $textHeight) / 2],
                    'center-right' => ['x' => $width - $padding - $textWidth, 'y' => ($height + $textHeight) / 2],
                    'bottom-left' => ['x' => $padding, 'y' => $height - $padding],
                    'bottom-center' => ['x' => ($width - $textWidth) / 2, 'y' => $height - $padding],
                    'bottom-right' => ['x' => $width - $padding - $textWidth, 'y' => $height - $padding],
                ];
                
                $pos = $positions[$position];
                
                // Draw text with TrueType font
                imagettftext($core, $fontSize, 0, (int)$pos['x'], (int)$pos['y'], $textColor, $fontPath, $text);
            } else {
                // Fallback: Create a larger text image and paste it
                // Calculate text dimensions with GD built-in font
                $charWidth = imagefontwidth(5);
                $charHeight = imagefontheight(5);
                $baseTextWidth = $charWidth * strlen($text);
                $baseTextHeight = $charHeight;
                
                // Create a temporary image for the text at base size
                $textImg = imagecreatetruecolor($baseTextWidth, $baseTextHeight);
                imagesavealpha($textImg, true);
                $transparent = imagecolorallocatealpha($textImg, 0, 0, 0, 127);
                imagefill($textImg, 0, 0, $transparent);
                
                // Draw text on temp image
                $tempTextColor = imagecolorallocatealpha($textImg, $r, $g, $b, $alpha);
                imagestring($textImg, 5, 0, 0, $text, $tempTextColor);
                
                // Scale up the text image
                $scaleFactor = $fontSize / 13; // GD font 5 is roughly 13px
                $scaledWidth = (int)($baseTextWidth * $scaleFactor);
                $scaledHeight = (int)($baseTextHeight * $scaleFactor);
                
                $scaledTextImg = imagescale($textImg, $scaledWidth, $scaledHeight, IMG_BICUBIC);
                
                // Position mapping
                $positions = [
                    'top-left' => ['x' => $padding, 'y' => $padding],
                    'top-center' => ['x' => ($width - $scaledWidth) / 2, 'y' => $padding],
                    'top-right' => ['x' => $width - $padding - $scaledWidth, 'y' => $padding],
                    'center-left' => ['x' => $padding, 'y' => ($height - $scaledHeight) / 2],
                    'center' => ['x' => ($width - $scaledWidth) / 2, 'y' => ($height - $scaledHeight) / 2],
                    'center-right' => ['x' => $width - $padding - $scaledWidth, 'y' => ($height - $scaledHeight) / 2],
                    'bottom-left' => ['x' => $padding, 'y' => $height - $padding - $scaledHeight],
                    'bottom-center' => ['x' => ($width - $scaledWidth) / 2, 'y' => $height - $padding - $scaledHeight],
                    'bottom-right' => ['x' => $width - $padding - $scaledWidth, 'y' => $height - $padding - $scaledHeight],
                ];
                
                $pos = $positions[$position];
                
                // Copy scaled text onto main image
                imagecopy($core, $scaledTextImg, (int)$pos['x'], (int)$pos['y'], 0, 0, $scaledWidth, $scaledHeight);
                
                // Clean up
                imagedestroy($textImg);
                imagedestroy($scaledTextImg);
            }

            $encoded = $image->encode();

            return response()->json([
                'success' => true,
                'image' => base64_encode($encoded),
                'mime_type' => $uploadedFile->getMimeType(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Watermark failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Watermark failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
