<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Doctrine\Common\State\PersistProcessor;
use App\Entity\Guide;
use App\Entity\Touriste;
use App\Entity\Utilisateur;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserPasswordProcessor implements ProcessorInterface
{
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if ($data instanceof Utilisateur && $data->getPassword()) {
            $data->setPassword(
                $this->passwordHasher->hashPassword($data, $data->getPassword())
            );
        }

        // Assign roles based on entity type if not already present
        if ($data instanceof Guide && !in_array('ROLE_GUIDE', $data->getRoles())) {
            $data->setRoles(array_unique(array_merge($data->getRoles(), ['ROLE_GUIDE'])));
        } elseif ($data instanceof Touriste && !in_array('ROLE_TOURISTE', $data->getRoles())) {
            $data->setRoles(array_unique(array_merge($data->getRoles(), ['ROLE_TOURISTE'])));
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
