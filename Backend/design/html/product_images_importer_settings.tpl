{$meta_title=$btr->sviat__product_images_importer__settings_page_title scope=global}

<div class="main_header">
    <div class="main_header__item">
        <div class="main_header__inner">
            <div class="box_heading heading_page">{$btr->sviat__product_images_importer__settings_page_title|escape}</div>
        </div>
    </div>
    <div class="main_header__item">
        <div class="main_header__inner">
            <a href="{$root_url}/backend/index.php?controller=Sviat.ProductImagesImporter.ProductImagesImportLogAdmin"
                class="btn btn_small btn_border-info ml-1">{$btr->sviat__product_images_importer__btn_to_import_log|escape}
            </a>
            <a href="{$root_url}/backend/index.php?controller=Sviat.ProductImagesImporter.ProductImagesImporterAdmin"
                class="btn btn_small btn_blue btn_border_blue">
                {include file='svg_icon.tpl' svgId='images'}
                <span>{$btr->sviat__product_images_importer__import_tpl_link|escape}</span>
            </a>
        </div>
    </div>
</div>

{if $message_success}
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="alert alert--center alert--icon alert--success">
                <div class="alert__content">
                    <div class="alert__title">{$btr->sviat__product_images_importer__settings_saved|escape}</div>
                </div>
            </div>
        </div>
    </div>
{/if}

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="alert alert--icon alert--info">
            <div class="alert__content">
                <div class="alert__title">{$btr->sviat__product_images_importer__about_title|escape}</div>
                <p>{$btr->sviat__product_images_importer__about_1|escape}</p>
                <p class="mb-0">{$btr->sviat__product_images_importer__about_2|escape}</p>
            </div>
        </div>
    </div>
</div>

<form method="post">
    <input type="hidden" name="session_id" value="{$smarty.session.id|escape}">
    <div class="row">
        <div class="col-lg-6 col-md-12">
            <div class="boxed">
                <div class="heading_box">{$btr->sviat__product_images_importer__settings_title|escape}</div>
                <div class="form-group mb-0">
                    <div class="heading_label">
                        <span>{$btr->sviat__product_images_importer__min_image_size_default|escape}</span>
                        <i class="fn_tooltips" title="{$btr->sviat__product_images_importer__min_image_size_default_hint|escape}">
                            {include file='svg_icon.tpl' svgId='icon_tooltips'}
                        </i>
                    </div>
                    <select name="min_image_size_default" class="selectpicker form-control">
                        <option value="0"{if $pii_min_image_size_default == 0} selected{/if}>{$btr->sviat__product_images_importer__min_image_size_off|escape}</option>
                        {foreach $pii_min_image_sizes as $size}
                            <option value="{$size}"{if $pii_min_image_size_default == $size} selected{/if}>{$size}×{$size}</option>
                        {/foreach}
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-lg-6 col-md-12 clearfix">
            <button type="submit" class="btn btn_small btn_blue float-md-right">
                {include file='svg_icon.tpl' svgId='checked'}
                <span>{$btr->general_apply|escape}</span>
            </button>
        </div>
    </div>
</form>
