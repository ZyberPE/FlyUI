<?php

declare(strict_types=1);

namespace FlyUI;

use pocketmine\plugin\PluginBase;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;

use jojoe77777\FormAPI\SimpleForm;
use jojoe77777\FormAPI\ModalForm;

class Main extends PluginBase {

    public function onEnable(): void {
        $this->saveDefaultConfig();
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool {
        if(!$sender instanceof Player){
            return true;
        }

        if($command->getName() === "fly"){
            $this->openMainUI($sender);
        }

        return true;
    }

    private function openMainUI(Player $player): void {
        $config = $this->getConfig();

        $form = new SimpleForm(function(Player $player, ?int $data){
            if($data === null) return;

            switch($data){
                case 0:
                    $this->openConfirmUI($player, true);
                    break;

                case 1:
                    $this->openConfirmUI($player, false);
                    break;

                case 2:
                    // Close button
                    return;
            }
        });

        $form->setTitle($config->get("messages")["main-title"]);
        $form->setContent($config->get("messages")["main-content"]);

        $form->addButton($config->get("messages")["enable-button"]);
        $form->addButton($config->get("messages")["disable-button"]);
        $form->addButton($config->get("messages")["close-button"]);

        $player->sendForm($form);
    }

    private function openConfirmUI(Player $player, bool $enable): void {
        $config = $this->getConfig();

        $text = $enable ?
            $config->get("messages")["confirm-enable"] :
            $config->get("messages")["confirm-disable"];

        $form = new ModalForm(function(Player $player, bool $choice) use ($enable){
            if(!$choice) return;

            $config = $this->getConfig();
            $requirePerm = $config->get("settings")["require-permission"];

            if($requirePerm && !$player->hasPermission("flyui.fly") && !$player->hasPermission("flyui.bypass")){
                $player->sendMessage($config->get("messages")["no-permission"]);
                return;
            }

            if($enable){
                $player->setAllowFlight(true);
                $player->setFlying(true);
                $player->sendMessage($config->get("messages")["fly-enabled"]);
            } else {
                $player->setFlying(false);
                $player->setAllowFlight(false);
                $player->sendMessage($config->get("messages")["fly-disabled"]);
            }
        });

        $form->setTitle($config->get("messages")["confirm-title"]);
        $form->setContent($text);
        $form->setButton1($config->get("messages")["confirm-button"]);
        $form->setButton2($config->get("messages")["cancel-button"]);

        $player->sendForm($form);
    }
}
