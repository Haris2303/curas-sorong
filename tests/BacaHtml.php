<?php

trait BacaHtml
{
    private function parse(string $html): DOMXPath
    {
        $dokumen = new DOMDocument();
        libxml_use_internal_errors(true);
        $dokumen->loadHTML('<?xml encoding="utf-8">' . $html);
        libxml_clear_errors();

        return new DOMXPath($dokumen);
    }

    private function jumlah(DOMXPath $dom, string $xpath): int
    {
        return $dom->query($xpath)->length;
    }

    private function teks(DOMXPath $dom, string $xpath): string
    {
        return trim($dom->query($xpath)->item(0)?->textContent ?? '');
    }
}
