<?php

declare(strict_types=1);

namespace OCA\BirthdayReminder\Migration;

use OCA\BirthdayReminder\AppInfo\Application;
use OCP\IGroupManager;
use OCP\Migration\IOutput;
use OCP\Migration\IRepairStep;

/**
 * Creates the app's two access groups if they are missing. Registered in
 * info.xml for fresh installs and updates, because Nextcloud only applies
 * the schema part of migrations on a fresh install and therefore never runs
 * Version1020Date20260827120000::postSchemaChange() there.
 */
class CreateAccessGroups implements IRepairStep {
    public function __construct(
        private IGroupManager $groupManager,
    ) {
    }

    public function getName(): string {
        return 'Zugriffsgruppen der Geburtstagserinnerung anlegen';
    }

    public function run(IOutput $output): void {
        foreach ([Application::GROUP_VERANTWORTLICHE, Application::GROUP_ADMIN] as $groupId) {
            if ($this->groupManager->groupExists($groupId)) {
                continue;
            }
            if ($this->groupManager->createGroup($groupId) === null) {
                $output->warning('birthdayreminder: Gruppe "' . $groupId . '" konnte nicht angelegt werden');
                continue;
            }
            $output->info('birthdayreminder: Gruppe "' . $groupId . '" angelegt');
        }
    }
}
