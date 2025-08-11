<?php
namespace Ahmed\Custom\Controller\Route;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Catalog\Api\ProductRepositoryInterface;

class Index extends Action
{
    protected $redirectFactory;
    protected $productRepository;

    public function __construct(
        Context $context,
        RedirectFactory $redirectFactory,
        ProductRepositoryInterface $productRepository
    ) {
        parent::__construct($context);
        $this->redirectFactory = $redirectFactory;
        $this->productRepository = $productRepository;
    }

    public function execute()
    {
        // Choose a product SKU from sample data
        $sku = 'WS12'; 

        try {
            $product = $this->productRepository->get($sku);
            $productUrl = $product->getProductUrl();
        } catch (\Exception $e) {
            // fallback to home page if product not found
            $productUrl = $this->_url->getUrl('');
        }

        /** @var \Magento\Framework\Controller\Result\Redirect $resultRedirect */
        $resultRedirect = $this->redirectFactory->create();
        $resultRedirect->setUrl($productUrl);
        return $resultRedirect;
    }
}
