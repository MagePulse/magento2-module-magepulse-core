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

namespace MagePulse\Core\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\Module\ModuleListInterface;

class ConfigProvider extends ConfigProviderAbstract
{
    protected string $pathPrefix = 'magepulse_core/';
    protected string $moduleCode = 'MagePulse_Core';

    public const ACCOUNT_KEY = 'account/key';

    private EncryptorInterface $encryptor;

    public function __construct(
        ScopeConfigInterface $scopeConfig,
        ModuleListInterface $moduleList,
        EncryptorInterface $encryptor
    ) {
        parent::__construct($scopeConfig, $moduleList);
        $this->encryptor = $encryptor;
    }

    public function getAccountKey(): ?string
    {
        $key = $this->getValue(self::ACCOUNT_KEY);
        // Keys saved before encryption (or set through env/config files) are plain text.
        if (preg_match('/^\d+:\d+:/', $key)) {
            $key = $this->encryptor->decrypt($key);
        }
        return $key !== '' ? $key : null;
    }
}
