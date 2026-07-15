<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProfileRepository;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;

/**
 * Class ProfileService
 *
 * Handles business logic for user profile.
 */
class ProfileService
{
    public function __construct(
        protected ProfileRepository $profileRepository
    ) {}

    /**
     * Update basic profile info.
     *
     * @param User $user
     * @param array<string, mixed> $data
     * @return bool
     */
    public function updateProfileInfo(User $user, array $data): bool
    {
        if (isset($data['email']) && $user->email !== $data['email']) {
            $data['email_verified_at'] = null;
        }
        
        return $this->profileRepository->updateUser($user, $data);
    }
    
    /**
     * Update user password.
     *
     * @param User $user
     * @param string $newPassword
     * @return bool
     */
    public function updatePassword(User $user, string $newPassword): bool
    {
        return $this->profileRepository->updateUser($user, [
            'password' => Hash::make($newPassword)
        ]);
    }
    
    /**
     * Upload and update profile photo.
     *
     * @param User $user
     * @param UploadedFile $file
     * @return bool
     */
    public function updateProfilePhoto(User $user, UploadedFile $file): bool
    {
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }
        
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());
        
        // Resize to 300x300 and crop
        $image->cover(300, 300);
        
        $filename = 'profile_photos/' . uniqid() . '.webp';
        
        // Ensure directory exists
        if (!Storage::disk('public')->exists('profile_photos')) {
            Storage::disk('public')->makeDirectory('profile_photos');
        }
        
        // Encode as webp and save
        Storage::disk('public')->put($filename, (string) $image->toWebp(80));
        
        return $this->profileRepository->updateUser($user, [
            'profile_photo' => $filename
        ]);
    }
    
    /**
     * Delete profile photo.
     *
     * @param User $user
     * @return bool
     */
    public function deleteProfilePhoto(User $user): bool
    {
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }
        
        return $this->profileRepository->updateUser($user, [
            'profile_photo' => null
        ]);
    }
}
