<?php

namespace Napadon\Admin\App\Console\Commands;

use App\Models\User;
use DateTime;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Install extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'napadon-admin:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install Napadon Admin in project.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('================================================');
        $this->info('WELCOME TO NAPADON ADMIN INSTALL COMMAND');
        $this->info('================================================');

        \sleep(1);

        if($this->confirm("Publishing Assets ?", false)) {
            $this->isPublishingAssets = true;
        }

        if($this->confirm("NPM Process ?", false)) {
            $this->isNpmProcess = true;
        }


        /* =====================================================
         * การดำเนินการที่เกี่ยวข้องกับการแก้ไขไฟล์
         * ===================================================== */

        $this->isDelayForWritingToDisk = false;

        /*
         * แนะนำให้เอาอันนี้ขึ้นก่อนเพราะมีผลต่อคำสั่งชุดหลังๆ
         */
        // $this->updateFileContent(
        //     base_path('app/Models/User.php'),
        //     "use HasApiTokens, HasFactory, Notifiable;",
        //     "use HasApiTokens, HasFactory, Notifiable;\n\tuse \Spatie\Permission\Traits\HasRoles;",
        //     "use \Spatie\Permission\Traits\HasRoles;"
        // );

        $this->updateFileContent(
            base_path('routes/api.php'),
            null,
            '\Napadon\Admin\NapadonAdmin::apiRoutes();'
        );

        $this->updateFileContent(
            base_path('routes/web.php'),
            null,
            '\Napadon\Admin\NapadonAdmin::webRoutes();'
        );

        // เว้นเวลาไว้ให้ระบบเขียนไฟล์ให้ครบถ้วน
        if($this->isDelayForWritingToDisk) {
            $this->line('Wait 5 seconds for writing change');
            $bar = $this->output->createProgressBar(5);
            $bar->start();
            for($i = 1; $i <= 5; $i++) {
                \sleep(1);
                $bar->advance();
            }
            $bar->finish();
            $this->line('');
        }

        // Publish NapadonAdmin assets, database, and config files.
        if($this->isPublishingAssets) {
            $this->line('Publishing NapadonAdmin assets, database, and config files');
            $this->callSilent('vendor:publish', [ '--tag' => 'napadon-admin-once',   '--force' => false ]);
            $this->callSilent('vendor:publish', [ '--tag' => 'napadon-admin',        '--force' => true  ]);
        }

        // Migrate database.
        $this->line('Migrating the database tables into your application');
        // $this->callSilent('migrate');

        // Seed
        // $this->callSilent('db:seed', [ '--class' => '\Napadon\Admin\Database\Seeders\ProvinceSeeder' ]); // ตัวอย่างการเรียก Seed แบบที่เป็น Seed ของ Laravel
        $this->line('Seeding all reference data');
        // Seed แบบที่เขียนเป็นฟังก์ชันเอง
        // $this->syncGeographyDataFromOnlineDatasource($this);
        // $this->syncProvinceDataFromOnlineDatasource($this);
        // $this->syncDistrictDataFromOnlineDatasource($this);
        // $this->syncSubDistrictDataFromOnlineDatasource($this);

        // Create default user.
        $this->createUser('system@local',     'System');
        $this->createUser('developer@local',  'Developer',        'developer');
        $this->createUser('admin@local',      'Administrator',    'admin');

        // Publishing spatie/permission
        // $this->line('Publishing spatie/permission assets, database, and config files');
        // $this->callSilent('vendor:publish', ['--provider' => 'Spatie\Permission\PermissionServiceProvider', '--force' => true]);
        // $this->callSilent('config:clear');
        // $this->callSilent('migrate');

        // Add role
        // $this->line('Add role');
        // $this->callSilent( 'permission:create-role', [ 'name' => 'Developer'     ] );
        // $this->callSilent( 'permission:create-role', [ 'name' => 'Administrator' ] );
        // $this->callSilent( 'permission:create-role', [ 'name' => 'User'          ] );

        // Add role to Developer User
        // $this->line('Add role to Developer User');
        // $developer = User::where('email', 'developer@local')->first();
        // $developer->assignRole('User');
        // $developer->assignRole('Administrator');
        // $developer->assignRole('Developer');

        // Add role to Admin User
        // $this->line('Add role to Administrator User');
        // $admin = User::where('email', 'admin@local')->first();
        // $admin->assignRole('User');
        // $admin->assignRole('Administrator');


        // Set Timezone
        $this->updateFileContent(
            \config_path('app.php'),
            "'timezone' => 'UTC'",
            "'timezone' => 'Asia/Bangkok'"
        );

        // Set Locale
        $this->updateFileContent(
            \config_path('app.php'),
            "'locale' => 'en'",
            "'locale' => 'th'"
        );

        // Vite
        $this->updateFileContent(
            base_path('vite.config.js'),
            "'resources/js/app.js'",
            "'resources/js/app.js', 'vendor/napadon/admin/src/resources/css/app.sass', 'vendor/napadon/admin/src/resources/js/app.js'",
            'vendor/napadon/admin/src/resources/css/app.sass'
        );

        // NPM
        if($this->isNpmProcess) {
            \exec('npm install');
            \exec('npm install sass');
            \exec('npm run build');
        }

        $this->line('Bye.');

        return Command::SUCCESS;
    }

    private $isDelayForWritingToDisk    = false;
    private $isPublishingAssets         = false;
    private $isNpmProcess               = false;

    /**
     * updateFileContent
     *
     * 2023-12-22 ปรับปรุงฟังก์ชันนี้กับบอม เพื่อให้การแก้ไขไฟล์ต้นฉบับของ Laravel ทำได้ง่ายและประยุกต์ใช้กับไฟล์อื่น ๆ ได้
     *
     * @author Napadon Kaengkanna <napadon@playground.in.th>
     * @author Manuschanok  <email@email.com>
     *
     * @param string        $path           ไฟล์ต้นฉบับที่ต้องการแก้ไขข้อความ
     * @param string|null   $needle         ข้อความที่ต้องการแทนที่ (หากระบุเป็น null จะเขียนไว้ที่ส่วนท้ายสุดของไฟล์แทน)
     * @param string        $replace        ข้อความที่จะนำไปแทนที่ข้อความเดิม
     * @param string|null   $condition      เงื่อนไขในการตัดสินใจเขียน หากมีข้อความนี้อยู่แล้วระบบจะไม่เขียนไฟล์ หากไม่ระบุจะใช้ข้อความใน $replace มาตรวจสอบ
     * @return void
     */
    public function updateFileContent(string $path, string|null $needle, string $replace, string|null $condition = null){
        $condition  = $condition ?? $replace;
        $content    = file_get_contents($path);
        $result     = false;
        if( ! str_contains($content, $condition) ) {
            if(!empty($needle)){
                $content = str_replace($needle, $replace, $content);
            } else {
                $content .= "\n" . $replace;
            }
            $result = file_put_contents($path, $content);
        }
        if( $result ) {
            $this->isDelayForWritingToDisk = true;
            $this->info('updateFileContent '.$path.' : Success');
        } else {
            $this->line('updateFileContent '.$path.' : Is Already Updated');
        }
        return $result;
    }

    public function createUser($email, $name, $password = null) {
        if( ! User::where('email', $email)->first() ) {
            $user = new User();
            $user->name     = $name;
            $user->email    = $email;
            $user->password = bcrypt( $password ?? Str::random(128) );
            $user->save();
            $this->info("Creating {$email} user");
        } else {
            $this->line("{$email} user already exists");
        }
    }

    /**
     * Sync ข้อมูลภูมิภาคไปยังฐานข้อมูล โดยต้นฉบับของข้อมูลมาจาก คุณ Kongvut Sangkla ใน Github Repository
     * https://github.com/kongvut/thai-province-data
     * โดยจะดึงใหม่ทุกครั้งที่สั่งเพื่อความอัพเดท และใช้ไฟล์ Backup ที่โหลดเตรียมไว้ทดแทนเมื่อไม่สามารถเชื่อมต่อกับต้นฉบับได้
     *
     *
     *
     * @return void
     */
    public function syncGeographyDataFromOnlineDatasource() {
        try {
            // ดึงข้อมูลจากต้นฉบับ
            $dataFileUrl = "https://raw.githubusercontent.com/kongvut/thai-province-data/master/json/thai_geographies.json";
            $geographies = Http::withoutVerifying()->get($dataFileUrl)->json();
            if($geographies) {
                // ดึงข้อมูลจากต้นฉบับสำเร็จ
                $msg            = "Sync Geography data from online datasource";
            } else {
                // ไม่สามารถเชื่อมต่อกับต้นฉบับได้ ใช้ไฟล์ Backup แทน
                $this->warn('Cannot get new "Grography" data from online datasource');
                $dataFileUrl    = __DIR__.'/../ext/thai-province-data-master/json/thai_geographies.json';
                $geographies    = \json_decode( \file_get_contents($dataFileUrl), true );
                $msg            = "Sync Geography data from backup datasource";
            }
            // สร้างรายการใหม่หรืออัพเดทข้อมูล
            $this->line($msg);
            $this->withProgressBar($geographies, function($geography) {
                $dbGeography          = Geography::findOrNew($geography['id']);
                $dbGeography->id      = $geography['id'];
                $dbGeography->name    = $geography['name'];
                $dbGeography->save();
            });
            $this->line('');
        } catch(Exception $e) {
            $this->error($e->getMessage());
        }
    }

    /**
     * Sync ข้อมูลจังหวัดไปยังฐานข้อมูล โดยต้นฉบับของข้อมูลมาจาก คุณ Kongvut Sangkla ใน Github Repository
     * https://github.com/kongvut/thai-province-data
     * โดยจะดึงใหม่ทุกครั้งที่สั่งเพื่อความอัพเดท และใช้ไฟล์ Backup ที่โหลดเตรียมไว้ทดแทนเมื่อไม่สามารถเชื่อมต่อกับต้นฉบับได้
     *
     *
     * @return void
     */
    public function syncProvinceDataFromOnlineDatasource() {
        try {
            // ดึงข้อมูลจากต้นฉบับ
            $dataFileUrl = "https://raw.githubusercontent.com/kongvut/thai-province-data/master/json/thai_provinces.json";
            $provinces = Http::withoutVerifying()->get($dataFileUrl)->json();
            if($provinces) {
                // ดึงข้อมูลจากต้นฉบับสำเร็จ
                $msg            = "Sync Province data from online datasource";
            } else {
                // ไม่สามารถเชื่อมต่อกับต้นฉบับได้ ใช้ไฟล์ Backup แทน
                $this->warn('Cannot get new "Grography" data from online datasource');
                $dataFileUrl    = __DIR__.'/../ext/thai-province-data-master/json/thai_provinces.json';
                $provinces    = \json_decode( \file_get_contents($dataFileUrl), true );
                $msg            = "Sync Province data from backup datasource";
            }
            // สร้างรายการใหม่หรืออัพเดทข้อมูล
            $this->line($msg);
            $this->withProgressBar($provinces, function($province) {

                $createdAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s',   $province['created_at']) ) {
                    $createdAt = $date->format('Y-m-d H:i:s');
                }

                $updatedAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s.u', $province['updated_at']) ) {
                    $updatedAt = $date->format('Y-m-d H:i:s');
                }

                $deletedAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s',   $province['deleted_at']) ) {
                    $deletedAt = $date->format('Y-m-d H:i:s');
                }

                $dbProvince                 = Province::findOrNew($province['id']);
                $dbProvince->id             = $province['id'];
                $dbProvince->name_th        = $province['name_th'];
                $dbProvince->name_en        = $province['name_en'];
                $dbProvince->geography_id   = $province['geography_id'];
                $dbProvince->created_at     = $createdAt;
                $dbProvince->updated_at     = $updatedAt;
                $dbProvince->deleted_at     = $deletedAt;
                $dbProvince->save();

            });
            $this->line('');
        } catch(Exception $e) {
            $this->error($e->getMessage());
        }
    }

    /**
     * Sync ข้อมูลอำเภอไปยังฐานข้อมูล โดยต้นฉบับของข้อมูลมาจาก คุณ Kongvut Sangkla ใน Github Repository
     * https://github.com/kongvut/thai-province-data
     * โดยจะดึงใหม่ทุกครั้งที่สั่งเพื่อความอัพเดท และใช้ไฟล์ Backup ที่โหลดเตรียมไว้ทดแทนเมื่อไม่สามารถเชื่อมต่อกับต้นฉบับได้
     *
     *
     * @return void
     */
    public function syncDistrictDataFromOnlineDatasource() {
        try {
            // ดึงข้อมูลจากต้นฉบับ
            $dataFileUrl = "https://raw.githubusercontent.com/kongvut/thai-province-data/master/json/thai_amphures.json";
            $districts = Http::withoutVerifying()->get($dataFileUrl)->json();
            if($districts) {
                // ดึงข้อมูลจากต้นฉบับสำเร็จ
                $msg            = "Sync District data from online datasource";
            } else {
                // ไม่สามารถเชื่อมต่อกับต้นฉบับได้ ใช้ไฟล์ Backup แทน
                $this->warn('Cannot get new "District" data from online datasource');
                $dataFileUrl    = __DIR__.'/../ext/thai-province-data-master/json/thai_amphures.json';
                $districts      = \json_decode( \file_get_contents($dataFileUrl), true );
                $msg            = "Sync District data from backup datasource";
            }
            // สร้างรายการใหม่หรืออัพเดทข้อมูล
            $this->line($msg);
            $this->withProgressBar($districts, function($district) {

                $createdAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s', $district['created_at']) ) {
                    $createdAt = $date->format('Y-m-d H:i:s');
                }

                $updatedAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s.u', $district['updated_at']) ) {
                    $updatedAt = $date->format('Y-m-d H:i:s');
                }

                $deletedAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s', $district['deleted_at']) ) {
                    $deletedAt = $date->format('Y-m-d H:i:s');
                }

                $dbDistrict = District::findOrNew($district['id']);
                $dbDistrict->id             = $district['id'];
                $dbDistrict->name_th        = $district['name_th'];
                $dbDistrict->name_en        = $district['name_en'];
                $dbDistrict->province_id    = $district['province_id'];
                $dbDistrict->created_at     = $createdAt;
                $dbDistrict->updated_at     = $updatedAt;
                $dbDistrict->deleted_at     = $deletedAt;
                $dbDistrict->save();

            });
            $this->line('');
        } catch(Exception $e) {
            $this->error($e->getMessage());
        }
    }

    /**
     * Sync ข้อมูลตำบลไปยังฐานข้อมูล โดยต้นฉบับของข้อมูลมาจาก คุณ Kongvut Sangkla ใน Github Repository
     * https://github.com/kongvut/thai-province-data
     * โดยจะดึงใหม่ทุกครั้งที่สั่งเพื่อความอัพเดท และใช้ไฟล์ Backup ที่โหลดเตรียมไว้ทดแทนเมื่อไม่สามารถเชื่อมต่อกับต้นฉบับได้
     *
     *
     *
     * @return void
     */
    public function syncSubDistrictDataFromOnlineDatasource() {
        try {
            // ดึงข้อมูลจากต้นฉบับ
            $dataFileUrl = "https://raw.githubusercontent.com/kongvut/thai-province-data/master/json/thai_tambons.json";
            $subDistricts = Http::withoutVerifying()->get($dataFileUrl)->json();
            if($subDistricts) {
                // ดึงข้อมูลจากต้นฉบับสำเร็จ
                $msg            = "Sync Sub District data from online datasource";
            } else {
                // ไม่สามารถเชื่อมต่อกับต้นฉบับได้ ใช้ไฟล์ Backup แทน
                $this->warn('Cannot get new "Sub District" data from online datasource');
                $dataFileUrl    = __DIR__.'/../ext/thai-province-data-master/json/thai_tambons.json';
                $subDistricts      = \json_decode( \file_get_contents($dataFileUrl), true );
                $msg            = "Sync Sub District data from backup datasource";
            }
            // สร้างรายการใหม่หรืออัพเดทข้อมูล
            $this->line($msg);
            $this->withProgressBar($subDistricts, function($subDistrict) {

                $createdAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s', $subDistrict['created_at']) ) {
                    $createdAt = $date->format('Y-m-d H:i:s');
                }

                $updatedAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s.u', $subDistrict['updated_at']) ) {
                    $updatedAt = $date->format('Y-m-d H:i:s');
                }

                $deletedAt = null;
                if( $date = DateTime::createFromFormat('j/n/Y H:i:s', $subDistrict['deleted_at']) ) {
                    $deletedAt = $date->format('Y-m-d H:i:s');
                }

                $dbSubDistrict                  = SubDistrict::findOrNew($subDistrict['id']);
                $dbSubDistrict->id              = $subDistrict['id'];
                $dbSubDistrict->name_th         = $subDistrict['name_th'];
                $dbSubDistrict->name_en         = $subDistrict['name_en'];
                $dbSubDistrict->zip_code        = $subDistrict['zip_code'];
                $dbSubDistrict->district_id     = $subDistrict['amphure_id'];
                $dbSubDistrict->created_at      = $createdAt;
                $dbSubDistrict->updated_at      = $updatedAt;
                $dbSubDistrict->deleted_at      = $deletedAt;
                $dbSubDistrict->save();

            });
            $this->line('');
        } catch(Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
