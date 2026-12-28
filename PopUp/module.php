<?php

declare(strict_types=1);

class PopUp extends IPSModule
{
    private const PEOPLE = ['Matthias', 'Samuel', 'Bianca'];

    public function Create()
    {
        parent::Create();

        foreach (self::PEOPLE as $person) {
            $nameIdent = $person . '_PushUpName';
            $activeIdent = $person . '_PushUpAktiv';
            $this->RegisterVariableString($nameIdent, $nameIdent, '', 10 + array_search($person, self::PEOPLE, true) * 2);
            $this->RegisterVariableBoolean($activeIdent, $activeIdent, '~Switch', 11 + array_search($person, self::PEOPLE, true) * 2);
        }
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();

        foreach (self::PEOPLE as $person) {
            $nameIdent = $person . '_PushUpName';
            $activeIdent = $person . '_PushUpAktiv';
            $this->UpdateActiveState($nameIdent, $activeIdent);
            $this->RegisterMessage($this->GetIDForIdent($nameIdent), VM_UPDATE);
        }
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data)
    {
        parent::MessageSink($TimeStamp, $SenderID, $Message, $Data);

        if ($Message !== VM_UPDATE) {
            return;
        }

        foreach (self::PEOPLE as $person) {
            $nameIdent = $person . '_PushUpName';
            if ($SenderID === $this->GetIDForIdent($nameIdent)) {
                $this->UpdateActiveState($nameIdent, $person . '_PushUpAktiv');
                return;
            }
        }
    }

    private function UpdateActiveState(string $nameIdent, string $activeIdent): void
    {
        $nameID = $this->GetIDForIdent($nameIdent);
        $activeID = $this->GetIDForIdent($activeIdent);
        if ($nameID === false || $activeID === false) {
            return;
        }

        $name = trim((string)$this->GetValue($nameIdent));
        $this->SetValue($activeIdent, $name !== '');
    }
}
