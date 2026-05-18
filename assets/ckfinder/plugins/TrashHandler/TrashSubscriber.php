<?php

namespace CKSource\CKFinder\Plugin\TrashHandler;

use CKSource\CKFinder\Event\CKFinderEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class TrashSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents()
    {
        return [
            CKFinderEvent::COMMAND_BEFORE_EXECUTE => 'onBeforeExecute',
        ];
    }

    public function onBeforeExecute(CKFinderEvent $event)
    {
        $command = $event->getSubject();

        if ($command->getName() !== 'DeleteFiles') {
            return;
        }

        $app = $event->getCKFinder();
        $request = $app->getRequest();
        $workingFolder = $app->getWorkingFolder();

        $backend = $workingFolder->getBackend();
        $fs = $backend->getFilesystem();

        /* ===================== PARSE jsonData ===================== */
        $jsonData = $request->get('jsonData');
        if (!$jsonData) {
            return;
        }

        $data = json_decode($jsonData, true);
        if (!isset($data['files']) || !is_array($data['files'])) {
            return;
        }

        $moved = 0;

        foreach ($data['files'] as $file) {
            if (empty($file['name'])) continue;

            $filename = $file['name'];
            $folder   = ltrim($file['folder'] ?? '/', '/');

            // Path trong backend
            $src = rtrim($workingFolder->getPath(), '/') . '/'
                 . ($folder ? $folder . '/' : '')
                 . $filename;

            // Trash theo tháng
            $trashDir = 'trash/' . date('Y/m');
            $dst = $trashDir . '/' . $filename;

            $fs->createDirectory($trashDir);

            // Tránh trùng tên
            if ($fs->has($dst)) {
                $ext  = pathinfo($filename, PATHINFO_EXTENSION);
                $name = pathinfo($filename, PATHINFO_FILENAME);
                $dst  = $trashDir . '/' . $name . '-' . time() . ($ext ? '.' . $ext : '');
            }

            if ($fs->has($src)) {
                $fs->rename($src, $dst);
                $moved++;
            }
        }

        // Trả response hợp lệ cho CKFinder
        $command->setResponse([
            'deleted' => $moved,
            'error'   => null,
        ]);

        // CHẶN delete vật lý
        $event->stopPropagation();
    }
}
