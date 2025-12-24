<?php
/*php artisan make:controller PostController --resource --model=Post

php artisan make:controller PostApiController --api*/

class UserDto
{
    public function __construct(
        public string $name,
        public string $email,
        public string $role,
        public string $isVerified,
    )
    {

    }
}

class UserRepositoryEloquent implements UserRepository
{
    public function save(UserDto $userDto): ?int
    {
        return User::query()->insert([
            'name' => $userDto->name,
            'email' => $userDto->email,
            'role' => $userDto->role,
            'is_verified' => $userDto->isVerified,
        ]);
    }
}

interface UserRepository
{
    function save(UserDto $userDto): ?int;
}


class LegacyUserService
{

    const SUBJECT = 'Тема письма';

    private array $roles = ['admin', 'manager'];

    public function __construct(
        public Mailer $mailer,
        public UserRepository $userRepository,
    )
    {

    }

    /**
     * @param array $data
     * @param bool $notify
     * @param string $type
     * @return int
     * @throws Exception
     */
    public function processUser(UserDto $dto, bool $isNotify = true, string $type = 'default'): int
    {
        // @todo - вынести в Request
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email');
        }
        if (empty($data['name'])) {
            throw new Exception('Name is required');
        }

        $userId = $this->userRepository->save($dto);

        if (is_null($userId)) {
            throw new Exception('Could not create user');
        }

        if ($isNotify) {
            $this->sendMail($dto->email, self::SUBJECT, sprintf("%s %s", $dto->name, $dto->role));
        }

        Log::debug('create_user', sprintf("User created: %s %s", date('Y-m-d H:i:s'), $data['email']));

        return $userId;
    }

    private function sendMail(string $email, string $subject, string $body)
    {
        $this->mailer->send($email, $subject, $body);
    }
}
