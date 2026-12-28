<?php
/**
 * Copyright 2022-2026 NETCAT (www.netcat.pl)
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @author NETCAT <firma@netcat.pl>
 * @copyright 2022-2026 NETCAT (www.netcat.pl)
 * @license http://www.apache.org/licenses/LICENSE-2.0
 */

namespace VIESAPI;

/**
 * VIES API errors
 */
class Error
{
    const int NIP_BAD				= 7;
    const int CONTENT_SYNTAX		= 8;
    const int INVALID_PATH			= 10;
    const int EXCEPTION				= 11;
    const int NO_PERMISSION			= 12;
    const int GEN_INVOICES			= 13;
    const int GEN_SPEC_INV			= 14;
    const int SEND_INVOICE			= 15;
    const int SEND_ANNOUNCEMENT		= 17;
    const int INVOICE_PAYMENT		= 18;
    const int SEARCH_KEY_EMPTY		= 20;
    const int EUVAT_BAD				= 22;
    const int VIES_SYNC				= 23;
    const int PLAN_FEATURE			= 26;
    const int SEARCH_TYPE			= 27;
    const int NIP_FEATURE			= 30;
    const int TEST_MODE				= 33;
    const int ACCESS_DENIED			= 35;
    const int MAINTENANCE			= 36;
    const int BILLING_PLANS			= 37;
    const int DOCUMENT_PDF			= 38;
    const int EXPORT_PDF			= 39;
    const int GROUP_CHECKS			= 42;
    const int CLIENT_COUNTERS		= 43;
    const int SEND_REMAINDER		= 47;
    const int EXPORT_JPK			= 48;
    const int GEN_ORDER_INV			= 49;
    const int SEND_EXPIRATION		= 50;
    const int ORDER_CANCEL          = 52;
    const int AUTH_TIMESTAMP        = 54;
    const int AUTH_MAC              = 55;
    const int SEND_MAIL             = 56;
    const int AUTH_KEY              = 57;
    const int VIES_TOO_MANY_REQ     = 58;
    const int VIES_UNAVAILABLE      = 59;
    const int GEOCODE               = 60;
    const int BATCH_SIZE            = 61;
    const int BATCH_PROCESSING      = 62;
    const int BATCH_REJECTED        = 63;

    const int DB_AUTH_IP			= 101;
	const int DB_AUTH_KEY_STATUS	= 102;
	const int DB_AUTH_KEY_VALUE		= 103;
	const int DB_AUTH_OVER_PLAN		= 104;
	const int DB_CLIENT_LOCKED		= 105;
	const int DB_CLIENT_TYPE		= 106;
	const int DB_CLIENT_NOT_PAID	= 107;
	const int DB_AUTH_KEYID_VALUE	= 108;

	const int CLI_CONNECT           = 201;
	const int CLI_RESPONSE          = 202;
	const int CLI_NUMBER            = 203;
	const int CLI_NIP               = 204;
	const int CLI_EUVAT             = 205;
	const int CLI_EXCEPTION         = 206;
	const int CLI_DATEFORMAT        = 207;
	const int CLI_INPUT             = 208;
    const int CLI_BATCH_SIZE        = 209;

	private static array $codes = array(
		self::CLI_CONNECT     => 'Failed to connect to the VIES API service',
        self::CLI_RESPONSE    => 'VIES API service response has invalid format',
        self::CLI_NUMBER      => 'Invalid number type',
        self::CLI_NIP         => 'NIP is invalid',
        self::CLI_EUVAT       => 'EU VAT ID is invalid',
		self::CLI_EXCEPTION   => 'Function generated an exception',
		self::CLI_DATEFORMAT  => 'Date has an invalid format',
		self::CLI_INPUT       => 'Invalid input parameter',
        self::CLI_BATCH_SIZE  => 'Batch size limit exceeded [3-99]'
    );

    /**
     * Get an error message
     * @param int $code error code
     * @return string|null error message
     */
	public static function message(int $code): ?string
    {
	    if ($code < self::CLI_CONNECT || $code > self::CLI_BATCH_SIZE) {
	        return null;
        }

		return self::$codes[$code];
	}
}

/* EOF */
