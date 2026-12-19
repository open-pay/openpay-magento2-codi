<?php
/**
 * @category    Payments
 * @package     Openpay_Codi
 * @copyright   Openpay (http://openpay.mx)
 * @license     http://www.apache.org/licenses/LICENSE-2.0  Apache License Version 2.0
 */

namespace Openpay\Codi\Model\ResourceModel;

class OpenpayCustomer extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init('openpay_customers', 'openpay_customer_id');
    }
}
