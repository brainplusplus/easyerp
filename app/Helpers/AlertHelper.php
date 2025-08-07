<?php

namespace App\Helpers;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Jantinnerezo\LivewireAlert\Enums;
class AlertHelper
{
    public static function alert($message,
                                   $type = 'success',
                                   $title = 'Success', $position = 'center', $isAllowOutsideClick = true,
                                   $confirmButton = 'OK', $confirmAction = '', $confirmParams = [],
                                   $denyButton = '', $denyAction = '', $denyParams = [],
                                   $dismissAction = '', $dismissParams = [],
                                   $cancelButton = ''
    )
    {
        $alert = LivewireAlert::title($title);

        $alert->withOptions([
            Enums\Option::Timer->value => null,
            'width' => '400px',
            'background' => '#f0f0f0',
            'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
            'allowOutsideClick' => $isAllowOutsideClick,
        ]);

        if ($confirmButton != '') {
            $alert->withConfirmButton($confirmButton);
        }
        if ($confirmAction != '') {
            $alert->onConfirm($confirmAction, $confirmParams);
        }
        if ($denyButton != '') {
            $alert->withDenyButton($denyButton);
        }
        if ($denyAction != '') {
            $alert->onDeny($denyAction, $denyParams);
        }
        if ($dismissAction != '') {
            $alert->onDismiss($dismissAction, $dismissParams);
        }
        if ($cancelButton != '') {
            $alert->withCancelButton($cancelButton);
        }


        match ($type) {
            'error' => $alert->error(),
            'warning' => $alert->warning(),
            'info' => $alert->info(),
            default => $alert->success(),
        };

        $alert
            ->position($position)
            ->text($message);
        $alert->show();
    }

    public static function success($message,
                                 $title = 'Success', $position = 'center', $isAllowOutsideClick = true,
                                   $confirmButton = 'OK', $confirmAction = '', $confirmParams = [],
                                   $denyButton = '', $denyAction = '', $denyParams = [],
                                   $dismissAction = '', $dismissParams = []
    )
    {
        self::alert(message: $message,
            type: 'success',
            title: $title,
            position: $position,
            isAllowOutsideClick: $isAllowOutsideClick,
            confirmButton: $confirmButton,
            confirmAction: $confirmAction,
            confirmParams: $confirmParams,
            denyButton: $denyButton,
            denyAction: $denyAction,
            denyParams: $denyParams,
            dismissAction: $dismissAction,
            dismissParams: $dismissParams
        );
    }

    public static function error($message,
                                 $title = 'Success', $position = 'center', $isAllowOutsideClick = true,
                                 $confirmButton = 'OK', $confirmAction = '', $confirmParams = [],
                                 $denyButton = '', $denyAction = '', $denyParams = [],
                                 $dismissAction = '', $dismissParams = []
    )
    {
        self::alert(message: $message,
            type: 'error',
            title: $title,
            position: $position,
            isAllowOutsideClick: $isAllowOutsideClick,
            confirmButton: $confirmButton,
            confirmAction: $confirmAction,
            confirmParams: $confirmParams,
            denyButton: $denyButton,
            denyAction: $denyAction,
            denyParams: $denyParams,
            dismissAction: $dismissAction,
            dismissParams: $dismissParams
        );
    }

    public static function info($message,
                                 $title = 'Success', $position = 'center', $isAllowOutsideClick = true,
                                $confirmButton = 'OK', $confirmAction = '', $confirmParams = [],
                                $denyButton = '', $denyAction = '', $denyParams = [],
                                $dismissAction = '', $dismissParams = []
    )
    {
        self::alert(message: $message,
            type: 'info',
            title: $title,
            position: $position,
            isAllowOutsideClick: $isAllowOutsideClick,
            confirmButton: $confirmButton,
            confirmAction: $confirmAction,
            confirmParams: $confirmParams,
            denyButton: $denyButton,
            denyAction: $denyAction,
            denyParams: $denyParams,
            dismissAction: $dismissAction,
            dismissParams: $dismissParams
        );
    }

    public static function warning($message,
                                $title = 'Success', $position = 'center', $isAllowOutsideClick = true,
                                   $confirmButton = 'OK', $confirmAction = '', $confirmParams = [],
                                   $denyButton = '', $denyAction = '', $denyParams = [],
                                   $dismissAction = '', $dismissParams = []
    )
    {
        self::alert(message: $message,
            type: 'warning',
            title: $title,
            position: $position,
            isAllowOutsideClick: $isAllowOutsideClick,
            confirmButton: $confirmButton,
            confirmAction: $confirmAction,
            confirmParams: $confirmParams,
            denyButton: $denyButton,
            denyAction: $denyAction,
            denyParams: $denyParams,
            dismissAction: $dismissAction,
            dismissParams: $dismissParams
        );
    }
}
