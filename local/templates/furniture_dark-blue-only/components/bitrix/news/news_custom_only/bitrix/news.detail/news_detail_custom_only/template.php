<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>

<div class="article-card">
    <?if($arParams["DISPLAY_NAME"]!="N" && $arResult["NAME"]):?>
        <div class="article-card__title"><?=$arResult["NAME"]?></div>
    <?endif;?>
    <?if($arParams["DISPLAY_DATE"]!="N" && $arResult["DISPLAY_ACTIVE_FROM"]):?>
        <div class="article-card__date"><?=$arResult["DISPLAY_ACTIVE_FROM"]?></div>
    <?endif;?>
    <div class="article-card__content">
        <?if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arResult["DETAIL_PICTURE"])):?>
            <div class="article-card__image sticky">
                <img
                        src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>"
                        title="<?=$arResult["DETAIL_PICTURE"]["TITLE"]?>"
                        alt="<?=$arResult["DETAIL_PICTURE"]["ALT"]?>"
                        data-object-fit="cover"
                />
            </div>
        <?endif?>
        <div class="article-card__text">
            <div class="block-content" data-anim="anim-3">
                <p>
                <?=$arResult["DETAIL_TEXT"]?>
                </p>
            </div>
            <a class="article-card__button" href="<?=$arParams["BACK_URL"]?>">Назад к новостям</a>
        </div>
    </div>
</div>

<?php // дебаг
//echo '<pre>';
//htmlspecialchars(print_r($arResult));
//echo '</pre>';
?>