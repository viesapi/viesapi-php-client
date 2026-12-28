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
 * Legal form types
 */
abstract class LegalForm
{
    const int SOLE_PROPRIETORSHIP = 1;
    const int LIMITED_LIABILITY_COMPANY = 2;
    const int GENERAL_PARTNERSHIP = 3;
    const int JOINT_STOCK_COMPANY = 4;
    const int LIMITED_PARTNERSHIP = 5;
    const int PRIVATE_LIMITED_LIABILITY_COMPANY = 6;
    const int SINGLE_MEMBER_JOINT_STOCK_COMPANY = 7;
    const int SIMPLE_LIMITED_LIABILITY_COMPANY = 8;
    const int SINGLE_MEMBER_LIMITED_LIABILITY_COMPANY = 9;
    const int SIMPLIFIED_JOINT_STOCK_COMPANY = 10;
    const int SMALL_COMPANY = 11;
    const int LIMITED_JOINT_STOCK_PARTNERSHIP = 12;
    const int PROFESSIONAL_PARTNERSHIP = 13;
    const int LIMITED_LIABILITY_PARTNERSHIP = 14;
    const int PRIVATE_PARTNERSHIP = 15;
    const int LIMITED_LIABILITY_COMPANY_LIMITED_PARTNERSHIP = 16;
    const int LIMITED_LIABILITY_COMPANY_LIMITED_JOINT_STOCK_PARTNERSHIP = 17;
    const int PUBLIC_INSTITUTION = 18;
}

/* EOF */
