<?php

/*
 * This file is part of the Maximosojo Tools package.
 *
 * (c) https://maximosojo.github.io/tools-bundle
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Maximosojo\ToolsBundle\ORM\Id;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Id\AbstractIdGenerator;
use Symfony\Component\Uid\Uuid;

/**
 * Generador de UUID v7 (Time-ordered UUID) para llaves primarias en PostgreSQL
 *
 * @author Máximo Sojo <maxsojo13@gmail.com>
 */
class UuidV7Generator extends AbstractIdGenerator
{
    public function generate(EntityManager $em, $entity): string
    {
        return Uuid::v7()->toRfc4122();
    }

    public function generateId(EntityManagerInterface $em, $entity): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
