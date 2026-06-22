<?php

namespace app\service;

class InteractionCounter
{
    /**
     * @param array{count:int,exists:bool} $state
     * @return array{active:bool,count:int}
     */
    public function toggle(array $state): array
    {
        $count = max(0, (int)($state['count'] ?? 0));
        $exists = (bool)($state['exists'] ?? false);

        if ($exists) {
            return ['active' => false, 'count' => max(0, $count - 1)];
        }

        return ['active' => true, 'count' => $count + 1];
    }
}
