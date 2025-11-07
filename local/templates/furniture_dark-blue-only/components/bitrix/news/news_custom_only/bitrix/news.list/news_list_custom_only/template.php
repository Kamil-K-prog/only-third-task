<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>

<?php // дебаг
//echo '<pre>';
//print_r($arResult);
//echo '</pre>';
?>

<div id="barba-wrapper">
    <div class="article-list">
        <?php foreach ($arResult["ITEMS"] as $arItem): ?>

            <?php // Для редактирования, не трогать
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>

            <a class="article-item article-list__item" href="<?= $arItem["DETAIL_PAGE_URL"] ?>" data-anim="anim-3">
                <div class="article-item__background">
                    <?php if (is_array($arItem["PREVIEW_PICTURE"])): ?>
                        <img src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>"
                             alt="<?= $arItem["PREVIEW_PICTURE"]["ALT"] ?>"/>
                    <?php else: ?>
                        <img src="#" alt="No image"/>
                    <?php endif; ?>

                </div>
                <div class="article-item__wrapper">
                    <div class="article-item__title"><?= $arItem["NAME"] ?></div>
                    <div class="article-item__content"><?= $arItem["PREVIEW_TEXT"] ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
    <br/><?= $arResult["NAV_STRING"] ?>
<?php endif; ?>
</div>