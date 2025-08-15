<?php

namespace Napadon\Admin\App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class BuildFavicon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'napadon-admin:build-favicon';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Build favicon from config logo';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $baseLogo           = \public_path( config('napadon-admin.project_logo') );
        foreach(\config("napadon-admin.favicon") as $favicon) {
            $name = $favicon['name'];
            $size = $favicon['size'];

            if( $name == 'apple-touch-icon' && isset($favicon['bg-color']) ) {
                $resizedLogo = Image::make( $baseLogo )->resize( $size-20, $size-20 );
                Image::canvas( $size, $size, $favicon['bg-color'] )
                    ->insert($resizedLogo, 'top-left', 10, 10)
                    ->save( public_path("{$name}-{$size}x{$size}.png") )
                ;
            } else {
                Image::make( $baseLogo )
                    ->resize( $size, $size )
                    ->save( public_path("{$name}-{$size}x{$size}.png") )
                ;
            }
        }
    }

}
