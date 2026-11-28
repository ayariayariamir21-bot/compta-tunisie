<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Lets an operator set a user's password interactively (hidden input), so a
 * password never has to be copied from console output.
 */
final class SetUserPassword extends Command
{
    protected $signature = 'app:set-password {email : Adresse e-mail du compte}';

    protected $description = 'Définir le mot de passe d\'un utilisateur (saisie masquée)';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user === null) {
            $this->error("Aucun utilisateur avec l'adresse {$email}.");

            return self::FAILURE;
        }

        $password = (string) $this->secret('Nouveau mot de passe (8 caractères minimum)');
        $confirmation = (string) $this->secret('Confirmez le mot de passe');

        if ($password !== $confirmation) {
            $this->error('Les deux mots de passe ne correspondent pas.');

            return self::FAILURE;
        }

        $validator = Validator::make(['password' => $password], ['password' => ['required', Password::min(8)]]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first('password'));

            return self::FAILURE;
        }

        $user->forceFill(['password' => Hash::make($password)])->save();
        $this->info("Mot de passe mis à jour pour {$user->email}. Vous pouvez vous connecter.");

        return self::SUCCESS;
    }
}
