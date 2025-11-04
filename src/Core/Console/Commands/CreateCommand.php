<?php

namespace Dzion\Core\Console\Commands;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CreateCommand extends Command
{

    public function __construct(
        protected array $params,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        parent::configure();

        $this->setName('command:create');
        $this->addArgument('name');
        $this->setDescription('Создание команды');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = $input->getArgument('name');
        $data =  $this->getFile(__DIR__ . '/../Stubs/CreateCommand.stub');
        $replaceData = ["[{{COMMAND_NAME}}]" => $name];
        $data = $this->pregReplaceData($replaceData, $data);
        $this->createFile($this->params['path'] .'/' . $name . 'Command.php', $data);

        $output->writeln(sprintf('<info> Команда создана (' .$name. ') </info>'));
        return 0;
    }

}
