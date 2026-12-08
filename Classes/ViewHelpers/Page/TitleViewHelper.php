<?php

namespace Subugoe\Find\ViewHelpers\Page;

/*******************************************************************************
 * Copyright notice
 *
 * Copyright 2013 Sven-S. Porst, Göttingen State and University Library
 *                <porst@sub.uni-goettingen.de>
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 ******************************************************************************/
use Psr\Http\Message\ServerRequestInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * View Helper to join the elements of an array into a string.
 *
 * Usage examples are available in Private/Partials/Test.html.
 */
class TitleViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('title', 'string', 'the title to set for the page', false, null);
    }

    #[\Override]
    public function render(): void
    {
        $title = $this->arguments['title'];
        $title ??= $this->renderChildren();

        // Sanitize title to prevent XSS
        $title = htmlspecialchars((string)$title, ENT_QUOTES, 'UTF-8');

        /*
         * TYPO3 v14 removed $GLOBALS['TSFE']. Mutate the page record of the
         * request's PageInformation: the RecordPageTitleProvider (the default
         * title provider) reads it when the <title> tag is assembled.
         */
        $request = $this->renderingContext->getAttribute(ServerRequestInterface::class)
            ?? $GLOBALS['TYPO3_REQUEST'];
        $pageInformation = $request?->getAttribute('frontend.page.information');
        $pageRecord = $pageInformation?->getPageRecord() ?? [];
        if ($pageRecord !== []) {
            $pageRecord['title'] = $title;
            $pageInformation->setPageRecord($pageRecord);
        }
    }
}
