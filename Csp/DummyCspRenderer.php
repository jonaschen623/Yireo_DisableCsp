<?php
declare(strict_types=1);

namespace Yireo\DisableCsp\Csp;

use Magento\Csp\Api\CspRendererInterface;
use Magento\Framework\App\Response\HttpInterface as HttpResponse;
use Psr\Log\LoggerInterface;

/**
 * Dummy CSP Renderer that disables Content Security Policy functionality
 * 
 * WARNING: This renderer completely disables CSP protection, which may
 * expose the application to security vulnerabilities like XSS attacks.
 * Use only in controlled environments where CSP is not required.
 * 
 * This class intentionally provides empty implementation of CspRendererInterface
 * to effectively disable all CSP header generation in Magento 2.
 * 
 * @author Yireo
 * @package Yireo\DisableCsp\Csp
 * @since 1.0.0
 */
class DummyCspRenderer implements CspRendererInterface
{
    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * @var bool
     */
    private bool $hasLogged = false;

    /**
     * DummyCspRenderer constructor
     * 
     * @param LoggerInterface $logger
     */
    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Render CSP headers - intentionally empty to disable CSP
     * 
     * This method is called by Magento to render Content Security Policy headers
     * but intentionally does nothing to disable CSP functionality completely.
     * 
     * A warning is logged once per request cycle to track CSP bypass for audit purposes.
     * 
     * @param HttpResponse $response The HTTP response object that would normally receive CSP headers
     * @return void
     */
    public function render(HttpResponse $response): void
    {
        // Log warning once per request that CSP is disabled
        if (!$this->hasLogged) {
            $this->logger->warning(
                'CSP (Content Security Policy) has been disabled by Yireo_DisableCsp module. ' .
                'This may expose the application to security vulnerabilities.'
            );
            $this->hasLogged = true;
        }
        
        // Intentionally empty - CSP is disabled by this module
    }
}
