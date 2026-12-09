<?php

namespace Okay\Modules\Sviat\ProductImagesImporter\Backend\Controllers;

use Okay\Admin\Controllers\IndexAdmin;
use Okay\Modules\Sviat\ProductImagesImporter\Backend\Helpers\ProductImagesImportHelper;

class ProductImagesImporterSettingsAdmin extends IndexAdmin
{
    public function fetch()
    {
        if ($this->request->method('post')) {
            $this->settings->set(
                ProductImagesImportHelper::SETTING_MIN_IMAGE_SIZE,
                ProductImagesImportHelper::sanitizeMinImageSize($this->request->post('min_image_size_default'))
            );
            $this->design->assign('message_success', true);
        }

        $this->design->assign('pii_min_image_sizes', ProductImagesImportHelper::MIN_IMAGE_SIZES);
        $this->design->assign('pii_min_image_size_default', ProductImagesImportHelper::sanitizeMinImageSize(
            $this->settings->get(ProductImagesImportHelper::SETTING_MIN_IMAGE_SIZE)
        ));

        $this->response->setContent($this->design->fetch('product_images_importer_settings.tpl'));
    }
}
