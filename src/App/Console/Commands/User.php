<?php

namespace Napadon\Admin\App\Console\Commands;

use App\Models\User as UserModel;
use Illuminate\Console\Command;

class User extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'napadon-admin:user {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update user';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->argument('email');

        if(UserModel::where('email', $email)->first()){
            $choice = $this->choice('What do you want to do?', [
                'Nothing', 'Change Password'
            ], 0);
            switch($choice) {
                case 'Change Password':
                    $this->changePassword();
                    break;
            }
        } else {
            if($this->confirm('User not found, Create one?')) {
                $name       = $this->ask('Name');
                $password   = $this->secret('Password');
                $passwordConfirmation = $this->secret('Password Confirmation');

                if($password == $passwordConfirmation) {
                    $user = new UserModel();
                    $user->email = $email;
                    $user->password = bcrypt($password);
                    $user->name = $name;
                    $user->save();

                    $this->info('User created');
                } else {
                    $this->error('Password not match');
                }
            }
        }

        $this->line('Bye.');
        return Command::SUCCESS;
    }

    private function changePassword() {
        $password = $this->secret('New Password');
        $passwordConfirmation = $this->secret('New Password Confirmation');

        if($password == $passwordConfirmation) {
            $user = UserModel::where('email', $this->argument('email'))->first();
            $user->password = bcrypt($password);
            $user->save();

            $this->info('Password changed');
        } else {
            $this->error('Password not match');
        }
    }
}
