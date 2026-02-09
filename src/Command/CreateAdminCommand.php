<?php
// src/Command/CreateAdminCommand.php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class CreateAdminCommand extends Command
{
    protected static $defaultName = 'app:create-admin';
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Creates a new admin user')
            ->setHelp('This command allows you to create an admin user');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $helper = $this->getHelper('question');

        $output->writeln([
            'Admin User Creator',
            '==================',
            '',
        ]);

        // Ask for email
        $emailQuestion = new Question('Please enter the email: ');
        $email = $helper->ask($input, $output, $emailQuestion);

        // Ask for password
        $passwordQuestion = new Question('Please enter the password: ');
        $passwordQuestion->setHidden(true);
        $passwordQuestion->setHiddenFallback(false);
        $password = $helper->ask($input, $output, $passwordQuestion);

        // Ask for first name
        $firstNameQuestion = new Question('Please enter the first name: ');
        $firstName = $helper->ask($input, $output, $firstNameQuestion);

        // Ask for last name
        $lastNameQuestion = new Question('Please enter the last name: ');
        $lastName = $helper->ask($input, $output, $lastNameQuestion);

        // Create user
        $user = new User();
        $user->setEmail($email);
        $user->setPrenom($firstName);
        $user->setNom($lastName);
        $user->setRoles(['ROLE_ADMIN']);
        $user->setStatus('active');

        // Hash password
        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($hashedPassword);

        // Save user
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $output->writeln('');
        $output->writeln('<info>✓ Admin user created successfully!</info>');
        $output->writeln('');
        $output->writeln('Email: ' . $email);
        $output->writeln('Name: ' . $firstName . ' ' . $lastName);
        $output->writeln('');

        return Command::SUCCESS;
    }
}