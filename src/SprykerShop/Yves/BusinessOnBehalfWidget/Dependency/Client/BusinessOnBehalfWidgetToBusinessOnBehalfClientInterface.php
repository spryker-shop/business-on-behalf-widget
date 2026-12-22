<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\BusinessOnBehalfWidget\Dependency\Client;

use Generated\Shared\Transfer\CustomerTransfer;

interface BusinessOnBehalfWidgetToBusinessOnBehalfClientInterface
{
    public function isCompanyUserChangeAllowed(CustomerTransfer $customerTransfer): bool;
}
