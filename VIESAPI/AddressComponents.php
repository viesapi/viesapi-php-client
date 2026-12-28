<?php
/**
 * Copyright 2022-2026 NETCAT (www.netcat.pl)
 *
 * Licensed under the Apache License, Version 2.0 (the 'License');
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an 'AS IS' BASIS,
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
 * Trader address components
 */
class AddressComponents
{
    public ?string $country;

    public ?string $postal_code;

    public ?string $city;

    public ?string $street;

    public ?string $street_number;

    public ?string $house_number;

    public ?string $other;

    /**
     * Get object data as string
     * @return string
     */
    public function __toString()
    {
        return 'AddressComponents: [country = ' . $this->country
            . ', postal_code = ' . $this->postal_code
            . ', city = ' . $this->city
            . ', street = ' . $this->street
            . ', street_number = ' . $this->street_number
            . ', house_number = ' . $this->house_number
            . ', other = ' . $this->other
            . ']';
    }
}

/* EOF */
