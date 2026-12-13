<?php

namespace PicoFeed\Scraper;

interface ParserInterface
{
    /**
     * Execute the parser and return the contents.
     *
     * @return string
     */
    public function execute(): string;

    /**
     * Find link for next page of the article.
     *
     * @return string|null
     */
    public function findNextLink(): ?string;
}
