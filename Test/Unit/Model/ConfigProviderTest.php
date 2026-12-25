<?php
/*
 * MagePulse
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MagePulse Proprietary EULA
 * that is bundled with this package in the file LICENSE.
 * It is also available through the world-wide-web at this URL:
 * https://magepulse.com/legal/magento-license/
 *
 * @category    MagePulse
 * @package     MagePulse_Core
 * @copyright   Copyright (c) MagePulse (https://magepulse.com)
 * @license     https://magepulse.com/legal/magento-license/  MagePulse Proprietary EULA
 *
 */

declare(strict_types=1);

namespace MagePulse\Core\Test\Unit\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\Module\ModuleListInterface;
use MagePulse\Core\Model\ConfigProvider;
use PHPUnit\Framework\TestCase;

class ConfigProviderTest extends TestCase
{
    private function accountKeyFor(?string $stored): ?string
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn($stored);
        $encryptor = $this->createMock(EncryptorInterface::class);
        $encryptor->method('decrypt')->willReturn('decrypted');

        return (new ConfigProvider($scopeConfig, $this->createMock(ModuleListInterface::class), $encryptor))
            ->getAccountKey();
    }

    public function testEncryptedKeyIsDecrypted(): void
    {
        $this->assertSame('decrypted', $this->accountKeyFor('0:3:c29tZXRoaW5n'));
    }

    public function testExistingPlainTextKeyIsUsedAsIs(): void
    {
        $this->assertSame('plain-key', $this->accountKeyFor('plain-key'));
    }

    public function testUnsetKeyIsNull(): void
    {
        $this->assertNull($this->accountKeyFor(null));
    }
}
