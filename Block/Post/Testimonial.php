<?php

namespace Magiccart\Testimonial\Block\Post;

use Magiccart\Testimonial\Model\ResourceModel\Testimonial\CollectionFactory;
use Magiccart\Testimonial\Model\TestimonialFactory;
use Magento\Framework\App\ObjectManager;

class Testimonial extends \Magento\Framework\View\Element\Template 
{
	/**
	 * @var \Magento\Customer\Model\Session
	 */
	protected $customerSession;

	/**
	 * @var TestimonialFactory
	 */
	protected $testimonialFactory;

	/**
	 * @var CollectionFactory
	 */
	protected $testimonialCollectionFactory;

	/**
	 * @var \Magiccart\Testimonial\Model\Config\Source\Product
	 */
	protected $product;

	/**
	 * @var \Magiccart\Testimonial\Helper\Data
	 */
	public $helper;

	/**
	 * @param \Magento\Framework\View\Element\Template\Context $context 
	 * @param TestimonialFactory $testimonialFactory
	 * @param \Magento\Customer\Model\Session $customerSession
	 * @param array $data
	 * @param CollectionFactory|null $testimonialCollectionFactory
	 */
	public function __construct(
		\Magento\Framework\View\Element\Template\Context $context,
		\Magento\Customer\Model\Session $customerSession,
		TestimonialFactory $testimonialFactory,
		\Magiccart\Testimonial\Model\Config\Source\Product $product,
		\Magiccart\Testimonial\Helper\Data $helper,

		array $data = [],
		?CollectionFactory $testimonialCollectionFactory = null
	) {
		parent::__construct($context, $data);

		$this->customerSession 	  = $customerSession;		
		$this->testimonialFactory = $testimonialFactory;
		$this->testimonialCollectionFactory = $testimonialCollectionFactory
			?? ObjectManager::getInstance()->get(CollectionFactory::class);
		$this->product 			  = $product;
		$this->helper 			  = $helper;
		$this->pageConfig->getTitle()->set(__('Submit Your Testimonial'));
	}

	/**
	 * Add elements in layout
	 *
	 * @return
	 */
	protected function _prepareLayout()
	{
		return parent::_prepareLayout();
	}

	public function getCustomerSession()
	{
		return $this->customerSession;
	}
	
	/**
	 * @return
	 */
	public function getTestimonial() {
		$store = $this->_storeManager->getStore()->getId();
		$collection = $this->testimonialCollectionFactory->create()
			->addFieldToFilter('status', 1)
			->addFieldToFilter('stores',array( array('finset' => 0), array('finset' => $store)));

		$collection->setOrderByTestimonial();

		return $collection;
	}

	public function getProducts()
	{
		return $this->product->getProductCollection();
	}

	public function getStoreId()
	{
		return $this->_storeManager->getStore()->getId();
	}

	public function getConfig($config)
	{
		return $this->helper->getConfigModule('general/'.$config);
	}
	
	/**
	 * @return
	 */
	protected function _toHtml() 
	{
		// if(!$this->helper->getConfigModule('general/enabled')) return;
		return parent::_toHtml();
	}
	
	public function getFormAction()
    {
        return $this->getUrl('testimonial/index/post', ['_secure' => true]);
    }

}