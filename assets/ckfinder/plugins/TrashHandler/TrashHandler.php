<?php

namespace CKSource\CKFinder\Plugin\TrashHandler;

use CKSource\CKFinder\CKFinder;
use CKSource\CKFinder\Event\CKFinderEvent;
use CKSource\CKFinder\Event\BeforeCommandEvent;
use CKSource\CKFinder\Command\CommandAbstract;
use CKSource\CKFinder\Acl\Acl;
use CKSource\CKFinder\Acl\Permission;
use CKSource\CKFinder\Error;
use CKSource\CKFinder\Exception\InvalidExtensionException;
use CKSource\CKFinder\Exception\InvalidRequestException;
use CKSource\CKFinder\Exception\UnauthorizedException;
use CKSource\CKFinder\Filesystem\File\DeletedFile;
use CKSource\CKFinder\Filesystem\Path;
use CKSource\CKFinder\Plugin\PluginInterface;
use CKSource\CKFinder\ResourceType\ResourceTypeFactory;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;

class TrashHandler implements EventSubscriberInterface, PluginInterface
{
    protected CKFinder $app;

    public static function getSubscribedEvents()
    {
        return [
            CKFinderEvent::BEFORE_COMMAND_DELETE_FILES => 'onBeforeDeleteFiles'
        ];
    }

    public function setContainer(CKFinder $app)
    {
        $this->app = $app;
    }

    public function getDefaultConfig()
    {
        return [
            'trashDir' => 'filemanager/trash',
            'datePathFormat' => 'Y/m'
        ];
    }

    public function onBeforeDeleteFiles(CKFinderEvent $event)
    {
        if (!$event instanceof BeforeCommandEvent) {
            return;
        }
        $event->setCommandObject(new TrashDeleteFilesCommand($event->getContainer()));
    }
}

class TrashDeleteFilesCommand extends CommandAbstract
{
    protected $requestMethod = Request::METHOD_POST;

    protected $requires = [
        Permission::FILE_DELETE,
    ];

    /**
     * @throws InvalidExtensionException
     * @throws InvalidRequestException
     * @throws UnauthorizedException
     */
    public function execute(Request $request, ResourceTypeFactory $resourceTypeFactory, Acl $acl, EventDispatcher $dispatcher): array
    {
        $deletedFiles = $request->request->all('files');

        if (empty($deletedFiles)) {
            $jsonData = $request->get('jsonData');
            if ($jsonData) {
                $data = json_decode($jsonData, true);
                $deletedFiles = $data['files'] ?? [];
            }
        }

        $deleted = 0;
        $errors = [];

        foreach ($deletedFiles as $arr) {
            if (!isset($arr['name'], $arr['type'], $arr['folder'])) {
                throw new InvalidRequestException('Invalid request');
            }

            if (!$acl->isAllowed($arr['type'], $arr['folder'], Permission::FILE_DELETE)) {
                throw new UnauthorizedException();
            }
        }

        $trashBase = $this->app['config']->get('TrashHandler.trashDir');
        $datePath = date($this->app['config']->get('TrashHandler.datePathFormat'));

        foreach ($deletedFiles as $arr) {
            if (empty($arr['name'])) {
                continue;
            }

            $resourceType = $resourceTypeFactory->getResourceType($arr['type']);
            $deletedFile = new DeletedFile($arr['name'], $arr['folder'], $resourceType, $this->app);

            if ($deletedFile->isValid()) {
                $backend = $resourceType->getBackend();
                $trashDir = Path::combine($trashBase, $datePath);
                $destination = Path::combine($trashDir, $deletedFile->getFilename());

                $backend->createDirectory($trashDir);

                if ($backend->fileExists($destination)) {
                    $ext = pathinfo($deletedFile->getFilename(), PATHINFO_EXTENSION);
                    $name = pathinfo($deletedFile->getFilename(), PATHINFO_FILENAME);
                    $suffix = date('His');
                    $destination = Path::combine($trashDir, $name . '-' . $suffix . ($ext ? '.' . $ext : ''));
                }

                if ($backend->rename($deletedFile->getFilePath(), $destination)) {
                    $deletedFile->deleteThumbnails();
                    $deletedFile->deleteResizedImages();
                    $deletedFile->getCache()->delete(Path::combine($resourceType->getName(), $arr['folder'], $deletedFile->getFilename()));
                    ++$deleted;
                } else {
                    $deletedFile->addError(Error::ACCESS_DENIED);
                }
            }

            $errors = array_merge($errors, $deletedFile->getErrors());
        }

        $data = ['deleted' => $deleted];

        if (!empty($errors)) {
            $data['error'] = [
                'number' => Error::DELETE_FAILED,
                'errors' => $errors,
            ];
        }

        return $data;
    }
}
