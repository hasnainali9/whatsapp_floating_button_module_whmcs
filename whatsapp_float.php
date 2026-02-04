<?php
/**
 * WHMCS WhatsApp Floating Button Module
 *
 * @package    WHMCS
 * @author     WhatsApp Integration
 * @copyright  Copyright (c) 2026
 * @version    1.0.0
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

/**
 * Module metadata
 */
function whatsapp_float_MetaData()
{
    return [
        'DisplayName' => 'WhatsApp Floating Button',
        'APIVersion' => '1.1',
        'RequiresServer' => false,
        'DefaultNonSSL' => false,
        'DefaultSSL' => false,
    ];
}

/**
 * Module configuration
 */
function whatsapp_float_config()
{
    return [
        'name' => 'WhatsApp Floating Button',
        'description' => 'Add a modern WhatsApp floating button with animations to your WHMCS homepage',
        'version' => '1.0.0',
        'author' => 'Boostala',
        'language' => 'english',
        'fields' => [
            'phone_number' => [
                'FriendlyName' => 'Phone Number',
                'Type' => 'text',
                'Size' => '25',
                'Default' => '',
                'Description' => 'WhatsApp phone number with country code (e.g., 1234567890)',
                'Required' => true,
            ],
            'company_name' => [
                'FriendlyName' => 'Company Name',
                'Type' => 'text',
                'Size' => '50',
                'Default' => '',
                'Description' => 'Your company name to display in chat',
                'Required' => true,
            ],
            'logo_url' => [
                'FriendlyName' => 'Logo URL',
                'Type' => 'text',
                'Size' => '100',
                'Default' => '',
                'Description' => 'Full URL to your company logo',
                'Required' => false,
            ],
            'default_message' => [
                'FriendlyName' => 'Default Message',
                'Type' => 'textarea',
                'Rows' => '3',
                'Cols' => '60',
                'Default' => 'Hello! I would like to know more about your services.',
                'Description' => 'Pre-filled message when user clicks WhatsApp button',
                'Required' => false,
            ],
            'button_position' => [
                'FriendlyName' => 'Button Position',
                'Type' => 'dropdown',
                'Options' => [
                    'bottom-right' => 'Bottom Right',
                    'bottom-left' => 'Bottom Left',
                ],
                'Default' => 'bottom-right',
                'Description' => 'Position of the floating button',
            ],
            'button_size' => [
                'FriendlyName' => 'Button Size',
                'Type' => 'dropdown',
                'Options' => [
                    'small' => 'Small (50px)',
                    'medium' => 'Medium (60px)',
                    'large' => 'Large (70px)',
                ],
                'Default' => 'medium',
                'Description' => 'Size of the floating button',
            ],
            'animation_style' => [
                'FriendlyName' => 'Animation Style',
                'Type' => 'dropdown',
                'Options' => [
                    'pulse' => 'Pulse Effect',
                    'bounce' => 'Bounce Effect',
                    'shake' => 'Shake Effect',
                    'glow' => 'Glow Effect',
                    'swing' => 'Swing Effect',
                ],
                'Default' => 'pulse',
                'Description' => 'Animation effect for the button',
            ],
            'show_tooltip' => [
                'FriendlyName' => 'Show Tooltip',
                'Type' => 'yesno',
                'Default' => 'yes',
                'Description' => 'Show "Chat with us" tooltip on hover',
            ],
            'tooltip_text' => [
                'FriendlyName' => 'Tooltip Text',
                'Type' => 'text',
                'Size' => '50',
                'Default' => 'Chat with us on WhatsApp',
                'Description' => 'Text to display in tooltip',
            ],
            'greeting_message' => [
                'FriendlyName' => 'Greeting Message',
                'Type' => 'text',
                'Size' => '100',
                'Default' => 'Hi! How can we help you?',
                'Description' => 'The greeting message shown in the chat bubble',
            ],
            'logo_object_fit' => [
                'FriendlyName' => 'Logo Object Fit',
                'Type' => 'dropdown',
                'Options' => [
                    'cover' => 'Cover (Fill and Crop)',
                    'contain' => 'Contain (Fit Inside)',
                    'fill' => 'Fill (Stretch)',
                    'scale-down' => 'Scale Down',
                ],
                'Default' => 'cover',
                'Description' => 'How the logo should fit inside the circle',
            ],
            'logo_object_position' => [
                'FriendlyName' => 'Logo Position',
                'Type' => 'dropdown',
                'Options' => [
                    'center' => 'Center',
                    'top' => 'Top',
                    'bottom' => 'Bottom',
                    'left' => 'Left',
                    'right' => 'Right',
                    'top left' => 'Top Left',
                    'top right' => 'Top Right',
                    'bottom left' => 'Bottom Left',
                    'bottom right' => 'Bottom Right',
                ],
                'Default' => 'center',
                'Description' => 'Logo alignment inside the circle',
            ],
            'enable_homepage_only' => [
                'FriendlyName' => 'Homepage Only',
                'Type' => 'yesno',
                'Default' => 'yes',
                'Description' => 'Show button only on homepage (No = show on all pages)',
            ],
            'force_show_everywhere' => [
                'FriendlyName' => 'Force Show (Troubleshooting)',
                'Type' => 'yesno',
                'Default' => '',
                'Description' => 'If enabled, the button will be injected on all client pages regardless of homepage detection (use for troubleshooting).',
            ],
        ],
    ];
}

/**
 * Activate module
 */
function whatsapp_float_activate()
{
    return [
        'status' => 'success',
        'description' => 'WhatsApp Floating Button module activated successfully!',
    ];
}

/**
 * Deactivate module
 */
function whatsapp_float_deactivate()
{
    return [
        'status' => 'success',
        'description' => 'WhatsApp Floating Button module deactivated successfully!',
    ];
}

/**
 * Output the WhatsApp button on the page
 */
function whatsapp_float_output($vars)
{
    // No admin output needed
    return '';
}

/**
 * Client area output
 */
function whatsapp_float_clientarea($vars)
{
    // Get module configuration
    $phoneNumber = $vars['phone_number'];
    $companyName = $vars['company_name'];
    $logoUrl = $vars['logo_url'];
    $defaultMessage = $vars['default_message'];
    $buttonPosition = $vars['button_position'];
    $buttonSize = $vars['button_size'];
    $animationStyle = $vars['animation_style'];
    $showTooltip = $vars['show_tooltip'];
    $tooltipText = $vars['tooltip_text'];
    $homepageOnly = $vars['enable_homepage_only'];

    // Check if we should display on current page
    $currentPage = isset($_GET['action']) ? $_GET['action'] : 'home';

    if ($homepageOnly && $currentPage !== 'home') {
        return '';
    }

    // Generate the output
    $output = whatsapp_float_generateHTML(
        $phoneNumber,
        $companyName,
        $logoUrl,
        $defaultMessage,
        $buttonPosition,
        $buttonSize,
        $animationStyle,
        $showTooltip,
        $tooltipText,
        $vars['greeting_message'] ?? 'Hi! How can we help you?',
        $vars['logo_object_fit'] ?? 'cover',
        $vars['logo_object_position'] ?? 'center'
    );

    return [
        'pagetitle' => 'WhatsApp Chat',
        'breadcrumb' => ['index.php?action=home' => 'Home'],
        'templatefile' => 'whatsapp_float',
        'requirelogin' => false,
        'vars' => [
            'output' => $output,
        ],
    ];
}

/**
 * Generate HTML for WhatsApp button
 */
function whatsapp_float_generateHTML($phone, $company, $logo, $message, $position, $size, $animation, $showTooltip, $tooltipText, $greetingMessage = 'Hi! How can we help you?', $logoObjectFit = 'cover', $logoObjectPosition = 'center')
{
    // Sanitize inputs
    $phone = preg_replace('/[^0-9]/', '', $phone);
    $company = htmlspecialchars($company, ENT_QUOTES, 'UTF-8');
    $logo = htmlspecialchars($logo, ENT_QUOTES, 'UTF-8');
    $message = urlencode($message);
    $tooltipText = htmlspecialchars($tooltipText, ENT_QUOTES, 'UTF-8');

    // Button size mapping
    $sizeMap = [
        'small' => '50px',
        'medium' => '60px',
        'large' => '70px',
    ];
    $buttonSizePx = $sizeMap[$size] ?? '60px';

    // Position CSS
    $positionCSS = $position === 'bottom-left'
        ? 'left: 30px; right: auto;'
        : 'right: 30px; left: auto;';

    // Tooltip side CSS (avoid invalid CSS like "bottom-right: 80px")
    $tooltipSideProp = $position === 'bottom-left' ? 'left' : 'right';
    $tooltipOppositeProp = $position === 'bottom-left' ? 'right' : 'left';

    // WhatsApp URL
    $whatsappURL = "https://wa.me/{$phone}?text={$message}";

    // Use decoded default message for textarea
    $defaultMessageText = urldecode($message);
    $defaultMessageTextEsc = htmlspecialchars($defaultMessageText, ENT_QUOTES, 'UTF-8');

    // Sanitize greeting message
    $greetingMessageEsc = htmlspecialchars($greetingMessage, ENT_QUOTES, 'UTF-8');

    // Sanitize logo styling
    $logoObjectFitSafe = in_array($logoObjectFit, ['cover', 'contain', 'fill', 'scale-down']) ? $logoObjectFit : 'cover';
    $logoObjectPositionSafe = htmlspecialchars($logoObjectPosition, ENT_QUOTES, 'UTF-8');

    // Optional logo markup
    $logoMarkup = '';
    if (!empty($logo)) {
        $logoMarkup = '<img class="whatsapp-chat-logo" src="' . $logo . '" alt="' . $company . '" style="object-fit: ' . $logoObjectFitSafe . '; object-position: ' . $logoObjectPositionSafe . ';" />';
    }

    $html = <<<HTML
<!-- WhatsApp Floating Button -->
<style>
    .whatsapp-float-wrapper {
        position: fixed;
        bottom: 30px;
        {$positionCSS}
        z-index: 99999;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .whatsapp-float-button {
        width: {$buttonSizePx};
        height: {$buttonSizePx};
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
        transition: all 0.3s ease;
        position: relative;
        text-decoration: none;
        animation: whatsapp-{$animation} 2s infinite;
    }

    .whatsapp-float-button:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 30px rgba(37, 211, 102, 0.6);
    }

    .whatsapp-float-button::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: rgba(37, 211, 102, 0.3);
        animation: whatsapp-ripple 1.5s infinite;
    }

    .whatsapp-float-icon {
        width: 60%;
        height: 60%;
        fill: white;
        position: relative;
        z-index: 1;
    }

    .whatsapp-tooltip {
        position: absolute;
        {$tooltipSideProp}: 80px;
        {$tooltipOppositeProp}: auto;
        top: 50%;
        transform: translateY(-50%);
        background: #fff;
        color: #333;
        padding: 10px 16px;
        border-radius: 8px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.2);
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 500;
    }

    .whatsapp-tooltip::after {
        content: '';
        position: absolute;
        top: 50%;
        {$tooltipSideProp}: -8px;
        transform: translateY(-50%);
        border-width: 8px;
        border-style: solid;
        border-color: transparent transparent transparent #fff;
    }

    .whatsapp-float-wrapper:hover .whatsapp-tooltip {
        opacity: 1;
        visibility: visible;
    }

    /* Chat popup - Modern Design */
    .whatsapp-chat-popup {
        position: absolute;
        bottom: calc({$buttonSizePx} + 18px);
        {$tooltipSideProp}: 0;
        {$tooltipOppositeProp}: auto;
        width: 360px;
        max-width: calc(100vw - 40px);
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3), 0 0 1px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px) scale(0.92);
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        backdrop-filter: blur(10px);
    }

    .whatsapp-chat-popup.is-open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .whatsapp-chat-header {
        background: linear-gradient(135deg, #128C7E 0%, #075E54 100%);
        color: #fff;
        padding: 18px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        overflow: hidden;
    }

    .whatsapp-chat-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .whatsapp-chat-logo {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        border: 2px solid rgba(255,255,255,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        position: relative;
        z-index: 1;
    }

    .whatsapp-chat-title {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .whatsapp-chat-title strong {
        font-size: 16px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        letter-spacing: -0.2px;
    }

    .whatsapp-chat-title span {
        font-size: 12px;
        opacity: 0.9;
        margin-top: 2px;
        font-weight: 400;
    }

    .whatsapp-chat-close {
        margin-left: auto;
        appearance: none;
        border: 0;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 6px;
        opacity: 0.95;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        position: relative;
        z-index: 1;
    }

    .whatsapp-chat-close:hover {
        background: rgba(255,255,255,0.25);
        transform: rotate(90deg);
    }

    .whatsapp-chat-body {
        padding: 18px 16px;
        background: linear-gradient(to bottom, #f0f2f5 0%, #e8eaed 100%);
        min-height: 160px;
        position: relative;
    }

    .whatsapp-chat-body::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(37, 211, 102, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(18, 140, 126, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    .whatsapp-chat-bubble {
        background: linear-gradient(135deg, #dcf8c6 0%, #d4f1be 100%);
        color: #1f2937;
        padding: 12px 14px;
        border-radius: 16px;
        border-bottom-left-radius: 4px;
        font-size: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.06);
        margin-bottom: 14px;
        position: relative;
        max-width: 85%;
        line-height: 1.5;
        font-weight: 400;
    }

    .whatsapp-chat-bubble::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: -8px;
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 0 0 12px 12px;
        border-color: transparent transparent #dcf8c6 transparent;
    }

    .whatsapp-chat-inputRow {
        display: flex;
        flex-direction: column;
        gap: 12px;
        position: relative;
        z-index: 1;
    }

    .whatsapp-chat-textarea {
        width: 100%;
        resize: none;
        border: 2px solid #e5e7eb;
        border-radius: 18px;
        padding: 14px 16px;
        font-size: 14px;
        line-height: 1.5;
        min-height: 52px;
        max-height: 120px;
        outline: none;
        background: #fff;
        color: #1f2937;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
        font-family: inherit;
        overflow-y: auto;
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE/Edge */
    }

    .whatsapp-chat-textarea::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }

    .whatsapp-chat-textarea:focus {
        border-color: #25D366;
        box-shadow: 0 2px 12px rgba(37, 211, 102, 0.2), 0 0 0 4px rgba(37, 211, 102, 0.08);
        background: #fff;
    }

    .whatsapp-chat-textarea::placeholder {
        color: #9ca3af;
        font-size: 14px;
    }

    .whatsapp-chat-send {
        appearance: none;
        border: 0;
        background: linear-gradient(135deg, #25D366 0%, #1fa855 100%);
        color: #fff;
        border-radius: 50px;
        padding: 14px 24px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        white-space: nowrap;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        position: relative;
        overflow: hidden;
        letter-spacing: 0.3px;
    }

    .whatsapp-chat-send::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .whatsapp-chat-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(37, 211, 102, 0.5);
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .whatsapp-float-wrapper {
            bottom: 20px;
            {$tooltipSideProp}: 20px;
            {$tooltipOppositeProp}: auto;
        }

        .whatsapp-tooltip {
            display: none;
        }

        .whatsapp-chat-popup {
            width: calc(100vw - 40px);
            max-width: 340px;
            bottom: calc({$buttonSizePx} + 14px);
        }

        .whatsapp-chat-header {
            padding: 16px 14px;
        }

        .whatsapp-chat-body {
            padding: 16px 14px;
            min-height: 140px;
        }

        .whatsapp-chat-logo {
            width: 38px;
            height: 38px;
        }
    }

    /* Pulse Animation */
    @keyframes whatsapp-pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    /* Bounce Animation */
    @keyframes whatsapp-bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-10px);
        }
        60% {
            transform: translateY(-5px);
        }
    }

    /* Shake Animation */
    @keyframes whatsapp-shake {
        0%, 100% {
            transform: rotate(0deg);
        }
        10%, 30%, 50%, 70%, 90% {
            transform: rotate(-5deg);
        }
        20%, 40%, 60%, 80% {
            transform: rotate(5deg);
        }
    }

    /* Glow Animation */
    @keyframes whatsapp-glow {
        0%, 100% {
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
        }
        50% {
            box-shadow: 0 4px 30px rgba(37, 211, 102, 0.8);
        }
    }

    /* Swing Animation */
    @keyframes whatsapp-swing {
        0%, 100% {
            transform: rotate(0deg);
        }
        20% {
            transform: rotate(15deg);
        }
        40% {
            transform: rotate(-10deg);
        }
        60% {
            transform: rotate(5deg);
        }
        80% {
            transform: rotate(-5deg);
        }
    }

    /* Ripple Animation */
    @keyframes whatsapp-ripple {
        0% {
            transform: scale(1);
            opacity: 0.5;
        }
        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }
</style>

<div class="whatsapp-float-wrapper" data-wa-phone="{$phone}" data-wa-company="{$company}">
    <a href="{$whatsappURL}" target="_blank" class="whatsapp-float-button" rel="noopener noreferrer" aria-label="Chat on WhatsApp" data-wa-trigger>
        <svg class="whatsapp-float-icon" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 0c-8.837 0-16 7.163-16 16 0 2.825 0.737 5.607 2.137 8.048l-2.137 7.952 8.135-2.135c2.369 1.228 5.010 1.885 7.865 1.885 8.837 0 16-7.163 16-16s-7.163-16-16-16zM16 29.25c-2.475 0-4.853-0.656-6.936-1.897l-0.502-0.293-4.831 1.265 1.294-4.813-0.332-0.538c-1.371-2.186-2.093-4.708-2.093-7.318 0-7.57 6.18-13.75 13.75-13.75s13.75 6.18 13.75 13.75-6.18 13.75-13.75 13.75zM23.308 19.558c-0.385-0.193-2.271-1.121-2.623-1.249s-0.607-0.193-0.865 0.193c-0.257 0.385-0.996 1.249-1.221 1.506s-0.449 0.289-0.834 0.096c-0.385-0.193-1.627-0.599-3.098-1.911-1.146-1.025-1.918-2.289-2.144-2.674s-0.024-0.594 0.169-0.786c0.174-0.174 0.385-0.449 0.578-0.674s0.257-0.385 0.385-0.642c0.128-0.257 0.064-0.481-0.032-0.674s-0.865-2.079-1.185-2.848c-0.321-0.77-0.642-0.642-0.865-0.642s-0.481-0.032-0.738-0.032c-0.257 0-0.674 0.096-1.026 0.481s-1.346 1.314-1.346 3.201c0 1.887 1.378 3.71 1.571 3.967s2.705 4.135 6.559 5.798c0.917 0.385 1.635 0.617 2.192 0.791 0.924 0.289 1.763 0.257 2.431 0.161 0.738-0.112 2.271-0.929 2.591-1.822s0.321-1.667 0.225-1.822c-0.096-0.161-0.353-0.257-0.738-0.449z" fill="currentColor"/>
        </svg>
    </a>

    <div class="whatsapp-chat-popup" data-wa-popup aria-hidden="true">
        <div class="whatsapp-chat-header">
            {$logoMarkup}
            <div class="whatsapp-chat-title">
                <strong>{$company}</strong>
                <span>Typically replies instantly</span>
            </div>
            <button type="button" class="whatsapp-chat-close" aria-label="Close" data-wa-close>&times;</button>
        </div>
        <div class="whatsapp-chat-body">
            <div class="whatsapp-chat-bubble">{$greetingMessageEsc}</div>
            <div class="whatsapp-chat-inputRow">
                <textarea class="whatsapp-chat-textarea" rows="2" placeholder="Type a message..." data-wa-message>{$defaultMessageTextEsc}</textarea>
                <button type="button" class="whatsapp-chat-send" data-wa-send>
                    <span class="whatsapp-chat-send-icon">✓</span>
                    <span>Send Message</span>
                </button>
            </div>
        </div>
    </div>
HTML;

    if ($showTooltip) {
        $html .= <<<HTML
    <div class="whatsapp-tooltip">{$tooltipText}</div>
HTML;
    }

    $html .= <<<HTML
</div>

<script>
(function() {
    var wrapper = document.querySelector('.whatsapp-float-wrapper');
    if (!wrapper) return;

    var trigger = wrapper.querySelector('[data-wa-trigger]');
    var popup = wrapper.querySelector('[data-wa-popup]');
    var closeBtn = wrapper.querySelector('[data-wa-close]');
    var sendBtn = wrapper.querySelector('[data-wa-send]');
    var textarea = wrapper.querySelector('[data-wa-message]');

    function openPopup() {
        if (!popup) return;
        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden', 'false');
        if (textarea) {
            textarea.focus();
            // Move cursor to end
            try { textarea.selectionStart = textarea.selectionEnd = textarea.value.length; } catch (e) {}
        }
    }

    function closePopup() {
        if (!popup) return;
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden', 'true');
    }

    function togglePopup() {
        if (!popup) return;
        if (popup.classList.contains('is-open')) {
            closePopup();
        } else {
            openPopup();
        }
    }

    // Click on the floating button toggles popup (prevents immediate WhatsApp redirect)
    if (trigger) {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            togglePopup();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            closePopup();
        });
    }

    // Close when clicking outside
    document.addEventListener('click', function(e) {
        if (!popup || !popup.classList.contains('is-open')) return;
        if (wrapper.contains(e.target)) return;
        closePopup();
    });

    // Send opens WhatsApp with user-provided message
    function sendToWhatsApp() {
        var phone = wrapper.getAttribute('data-wa-phone') || '';
        var msg = (textarea && typeof textarea.value === 'string') ? textarea.value : '';
        msg = msg.trim();

        if (!phone) return;
        var url = 'https://wa.me/' + encodeURIComponent(phone);
        if (msg) {
            url += '?text=' + encodeURIComponent(msg);
        }

        window.open(url, '_blank', 'noopener,noreferrer');
        closePopup();
    }

    if (sendBtn) {
        sendBtn.addEventListener('click', function() {
            sendToWhatsApp();
        });
    }

    if (textarea) {
        textarea.addEventListener('keydown', function(ev) {
            if (ev.key === 'Enter' && !ev.shiftKey) {
                ev.preventDefault();
                sendToWhatsApp();
            }
        });

        // Auto-grow textarea
        var autoGrow = function() {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
        };
        textarea.addEventListener('input', autoGrow);
        autoGrow();
    }
})();
</script>
HTML;

    return $html;
}

/**
 * NOTE:
 * Hook registrations have been moved to `hooks.php` in this module directory.
 * WHMCS loads hooks from /modules/addons/whatsapp_float/hooks.php automatically.
 * Keeping hooks out of this file avoids duplicate output and makes behavior consistent.
 */
