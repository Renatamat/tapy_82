{*
* NOTICE OF LICENSE
*
* This file is licenced under the Software License Agreement.
* With the purchase or the installation of the software in your application
* you accept the licence agreement.
*
* You must not modify, adapt or create derivative works of this source code
*
*  @author    tpay.com
*  @copyright 2010-2016 tpay.com
*  @license   LICENSE.txt
*}

{extends file="page.tpl"}
{block name='page_content'}
        {$paymentForm nofilter}
        <p class="cart_navigation clearfix" id="cart_navigation">
            <a class="button-exclusive btn btn-secondary mt-3 mb-3 btn-lg"
               href="{$link->getPageLink('order', true)|escape:'htmlall':'UTF-8'}">
                <i class="fa fa-angle-left" aria-hidden="true"></i>{l s='Other payment methods' mod='tpay'}
            </a>
        </p>
{/block}
