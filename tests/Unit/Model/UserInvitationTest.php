<?php

namespace Softspring\UserBundle\Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use Softspring\UserBundle\Model\UserInvitation;
use Softspring\UserBundle\Model\UserInvitationInterface;

class UserInvitationTest extends TestCase
{
    public function testMinimalInvitationProvidesEmailAccessors(): void
    {
        $invitation = new class() extends UserInvitation {
            public function getId(): mixed
            {
                return 1;
            }
        };

        $this->assertInstanceOf(UserInvitationInterface::class, $invitation);
        $this->assertNull($invitation->getEmail());
        $this->assertNull($invitation->getUserIdentifier());

        $invitation->setEmail('invited@example.com');

        $this->assertSame('invited@example.com', $invitation->getEmail());
        $this->assertSame('invited@example.com', $invitation->getUserIdentifier());
    }
}
