# package:fhir.onc.bhp@0.2.0 | example-bh-patient-example - FHIR R4

## Example Patient: bh-patient-example

{

"
resourceType
"
: 
"
Patient
"
,

"
id
"
: 
"
bh-patient-example
"
,

"
meta
"
: 
{

"
profile
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-patient|6.1.0
"

]

}
,

"
extension
"
: 
[

{

"
extension
"
: 
[

{

"
url
"
: 
"
ombCategory
"
,

"
valueCoding
"
: 
{

"
system
"
: 
"
urn:oid:2.16.840.1.113883.6.238
"
,

"
code
"
: 
"
2054-5
"
,

"
display
"
: 
"
Black or African American
"

}

}
,

{

"
url
"
: 
"
text
"
,

"
valueString
"
: 
"
Black or African American
"

}

]
,

"
url
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-race
"

}
,

{

"
extension
"
: 
[

{

"
url
"
: 
"
ombCategory
"
,

"
valueCoding
"
: 
{

"
system
"
: 
"
urn:oid:2.16.840.1.113883.6.238
"
,

"
code
"
: 
"
2186-5
"
,

"
display
"
: 
"
Not Hispanic or Latino
"

}

}
,

{

"
url
"
: 
"
text
"
,

"
valueString
"
: 
"
Not Hispanic or Latino
"

}

]
,

"
url
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-ethnicity
"

}
,

{

"
url
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-birthsex
"
,

"
valueCode
"
: 
"
M
"

}
,

{

"
url
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-sex
"
,

"
valueCode
"
: 
"
248153007
"

}
,

{

"
url
"
: 
"
http://hl7.org/fhir/us/military-service/StructureDefinition/military-service-veteran-status
"
,

"
valueBoolean
"
: 
true

}
,

{

"
extension
"
: 
[

{

"
url
"
: 
"
tribalAffiliation
"
,

"
valueCodeableConcept
"
: 
{

"
coding
"
: 
[

{

"
system
"
: 
"
http://terminology.hl7.org/CodeSystem/v3-TribalEntityUS
"
,

"
code
"
: 
"
187
"
,

"
display
"
: 
"
Paiute-Shoshone Tribe of the Fallon Reservation and Colony, Nevada
"

}

]
,

"
text
"
: 
"
Shoshone
"

}

}

]
,

"
url
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-tribal-affiliation
"

}

]
,

"
identifier
"
: 
[

{

"
use
"
: 
"
usual
"
,

"
type
"
: 
{

"
coding
"
: 
[

{

"
system
"
: 
"
http://terminology.hl7.org/CodeSystem/v2-0203
"
,

"
code
"
: 
"
MR
"
,

"
display
"
: 
"
Medical Record Number
"

}

]
,

"
text
"
: 
"
Medical Record Number
"

}
,

"
system
"
: 
"
http://hospital.smarthealthit.org
"
,

"
value
"
: 
"
1032702
"

}

]
,

"
active
"
: 
true
,

"
name
"
: 
[

{

"
use
"
: 
"
official
"
,

"
family
"
: 
"
Wolff
"
,

"
given
"
: 
[

"
Jennifer
"

]

}
,

{

"
use
"
: 
"
usual
"
,

"
family
"
: 
"
Wolff
"
,

"
given
"
: 
[

"
James
"

]
,

"
period
"
: 
{

"
start
"
: 
"
2016-07-22
"

}

}

]
,

"
telecom
"
: 
[

{

"
system
"
: 
"
phone
"
,

"
value
"
: 
"
555-555-5555
"
,

"
use
"
: 
"
home
"

}
,

{

"
system
"
: 
"
email
"
,

"
value
"
: 
"
james.wolff@example.com
"

}

]
,

"
gender
"
: 
"
male
"
,

"
birthDate
"
: 
"
1961-07-16
"
,

"
deceasedBoolean
"
: 
false
,

"
address
"
: 
[

{

"
use
"
: 
"
old
"
,

"
line
"
: 
[

"
49 MEADOW ST
"

]
,

"
city
"
: 
"
MIAMI
"
,

"
state
"
: 
"
FL
"
,

"
postalCode
"
: 
"
74047
"
,

"
country
"
: 
"
US
"
,

"
period
"
: 
{

"
start
"
: 
"
2016-12-06
"
,

"
end
"
: 
"
2020-07-22
"

}

}
,

{

"
line
"
: 
[

"
183 MOUNTAIN VIEW ST
"

]
,

"
city
"
: 
"
MIAMI
"
,

"
state
"
: 
"
FL
"
,

"
postalCode
"
: 
"
74048
"
,

"
country
"
: 
"
US
"
,

"
period
"
: 
{

"
start
"
: 
"
2020-07-22
"

}

}

]
,

"
communication
"
: 
[

{

"
language
"
: 
{

"
coding
"
: 
[

{

"
system
"
: 
"
urn:ietf:bcp:47
"
,

"
code
"
: 
"
en
"
,

"
display
"
: 
"
English
"

}

]
,

"
text
"
: 
"
English
"

}
,

"
preferred
"
: 
true

}

]

}

<
Patient
xmlns
=
"
http://hl7.org/fhir
"
>

<
id
value
=
"
bh-patient-example
"
 />

<
meta
>

<
profile
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-patient|6.1.0
"
 />

</
meta
>

<
extension
url
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-race
"
>

<
extension
url
=
"
ombCategory
"
>

<
valueCoding
>

<
system
value
=
"
urn:oid:2.16.840.1.113883.6.238
"
 />

<
code
value
=
"
2054-5
"
 />

<
display
value
=
"
Black or African American
"
 />

</
valueCoding
>

</
extension
>

<
extension
url
=
"
text
"
>

<
valueString
value
=
"
Black or African American
"
 />

</
extension
>

</
extension
>

<
extension
url
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-ethnicity
"
>

<
extension
url
=
"
ombCategory
"
>

<
valueCoding
>

<
system
value
=
"
urn:oid:2.16.840.1.113883.6.238
"
 />

<
code
value
=
"
2186-5
"
 />

<
display
value
=
"
Not Hispanic or Latino
"
 />

</
valueCoding
>

</
extension
>

<
extension
url
=
"
text
"
>

<
valueString
value
=
"
Not Hispanic or Latino
"
 />

</
extension
>

</
extension
>

<
extension
url
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-birthsex
"
>

<
valueCode
value
=
"
M
"
 />

</
extension
>

<
extension
url
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-sex
"
>

<
valueCode
value
=
"
248153007
"
 />

</
extension
>

<
extension
url
=
"
http://hl7.org/fhir/us/military-service/StructureDefinition/military-service-veteran-status
"
>

<
valueBoolean
value
=
"
true
"
 />

</
extension
>

<
extension
url
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-tribal-affiliation
"
>

<
extension
url
=
"
tribalAffiliation
"
>

<
valueCodeableConcept
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/v3-TribalEntityUS
"
 />

<
code
value
=
"
187
"
 />

<
display
value
=
"
Paiute-Shoshone Tribe of the Fallon Reservation and Colony, Nevada
"
 />

</
coding
>

<
text
value
=
"
Shoshone
"
 />

</
valueCodeableConcept
>

</
extension
>

</
extension
>

<
identifier
>

<
use
value
=
"
usual
"
 />

<
type
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/v2-0203
"
 />

<
code
value
=
"
MR
"
 />

<
display
value
=
"
Medical Record Number
"
 />

</
coding
>

<
text
value
=
"
Medical Record Number
"
 />

</
type
>

<
system
value
=
"
http://hospital.smarthealthit.org
"
 />

<
value
value
=
"
1032702
"
 />

</
identifier
>

<
active
value
=
"
true
"
 />

<
name
>

<
use
value
=
"
official
"
 />

<
family
value
=
"
Wolff
"
 />

<
given
value
=
"
Jennifer
"
 />

</
name
>

<
name
>

<
use
value
=
"
usual
"
 />

<
family
value
=
"
Wolff
"
 />

<
given
value
=
"
James
"
 />

<
period
>

<
start
value
=
"
2016-07-22
"
 />

</
period
>

</
name
>

<
telecom
>

<
system
value
=
"
phone
"
 />

<
value
value
=
"
555-555-5555
"
 />

<
use
value
=
"
home
"
 />

</
telecom
>

<
telecom
>

<
system
value
=
"
email
"
 />

<
value
value
=
"
james.wolff@example.com
"
 />

</
telecom
>

<
gender
value
=
"
male
"
 />

<
birthDate
value
=
"
1961-07-16
"
 />

<
deceasedBoolean
value
=
"
false
"
 />

<
address
>

<
use
value
=
"
old
"
 />

<
line
value
=
"
49 MEADOW ST
"
 />

<
city
value
=
"
MIAMI
"
 />

<
state
value
=
"
FL
"
 />

<
postalCode
value
=
"
74047
"
 />

<
country
value
=
"
US
"
 />

<
period
>

<
start
value
=
"
2016-12-06
"
 />

<
end
value
=
"
2020-07-22
"
 />

</
period
>

</
address
>

<
address
>

<
line
value
=
"
183 MOUNTAIN VIEW ST
"
 />

<
city
value
=
"
MIAMI
"
 />

<
state
value
=
"
FL
"
 />

<
postalCode
value
=
"
74048
"
 />

<
country
value
=
"
US
"
 />

<
period
>

<
start
value
=
"
2020-07-22
"
 />

</
period
>

</
address
>

<
communication
>

<
language
>

<
coding
>

<
system
value
=
"
urn:ietf:bcp:47
"
 />

<
code
value
=
"
en
"
 />

<
display
value
=
"
English
"
 />

</
coding
>

<
text
value
=
"
English
"
 />

</
language
>

<
preferred
value
=
"
true
"
 />

</
communication
>

</
Patient
>


| | |
| :--- | :--- |
| Patient.id[0] | bh-patient-example |
| Patient.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-patient|6.1.0 |
| Patient.extension[0].extension[0].url[0] | ombCategory |
| Patient.extension[0].extension[0].value[0].system[0] | urn:oid:2.16.840.1.113883.6.238 |
| Patient.extension[0].extension[0].value[0].code[0] | 2054-5 |
| Patient.extension[0].extension[0].value[0].display[0] | Black or African American |
| Patient.extension[0].extension[1].url[0] | text |
| Patient.extension[0].extension[1].value[0] | Black or African American |
| Patient.extension[0].url[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-race |
| Patient.extension[1].extension[0].url[0] | ombCategory |
| Patient.extension[1].extension[0].value[0].system[0] | urn:oid:2.16.840.1.113883.6.238 |
| Patient.extension[1].extension[0].value[0].code[0] | 2186-5 |
| Patient.extension[1].extension[0].value[0].display[0] | Not Hispanic or Latino |
| Patient.extension[1].extension[1].url[0] | text |
| Patient.extension[1].extension[1].value[0] | Not Hispanic or Latino |
| Patient.extension[1].url[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-ethnicity |
| Patient.extension[2].url[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-birthsex |
| Patient.extension[2].value[0] | M |
| Patient.extension[3].url[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-sex |
| Patient.extension[3].value[0] | 248153007 |
| Patient.extension[4].url[0] | http://hl7.org/fhir/us/military-service/StructureDefinition/military-service-veteran-status |
| Patient.extension[4].value[0] | True |
| Patient.extension[5].extension[0].url[0] | tribalAffiliation |
| Patient.extension[5].extension[0].value[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-TribalEntityUS |
| Patient.extension[5].extension[0].value[0].coding[0].code[0] | 187 |
| Patient.extension[5].extension[0].value[0].coding[0].display[0] | Paiute-Shoshone Tribe of the Fallon Reservation and Colony, Nevada |
| Patient.extension[5].extension[0].value[0].text[0] | Shoshone |
| Patient.extension[5].url[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-tribal-affiliation |
| Patient.identifier[0].use[0] | usual |
| Patient.identifier[0].type[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v2-0203 |
| Patient.identifier[0].type[0].coding[0].code[0] | MR |
| Patient.identifier[0].type[0].coding[0].display[0] | Medical Record Number |
| Patient.identifier[0].type[0].text[0] | Medical Record Number |
| Patient.identifier[0].system[0] | http://hospital.smarthealthit.org |
| Patient.identifier[0].value[0] | 1032702 |
| Patient.active[0] | True |
| Patient.name[0].use[0] | official |
| Patient.name[0].family[0] | Wolff |
| Patient.name[0].given[0] | Jennifer |
| Patient.name[1].use[0] | usual |
| Patient.name[1].family[0] | Wolff |
| Patient.name[1].given[0] | James |
| Patient.name[1].period[0].start[0] | 2016-07-22 |
| Patient.telecom[0].system[0] | phone |
| Patient.telecom[0].value[0] | 555-555-5555 |
| Patient.telecom[0].use[0] | home |
| Patient.telecom[1].system[0] | email |
| Patient.telecom[1].value[0] | james.wolff@example.com |
| Patient.gender[0] | male |
| Patient.birthDate[0] | 1961-07-16 |
| Patient.deceased[0] | False |
| Patient.address[0].use[0] | old |
| Patient.address[0].line[0] | 49 MEADOW ST |
| Patient.address[0].city[0] | MIAMI |
| Patient.address[0].state[0] | FL |
| Patient.address[0].postalCode[0] | 74047 |
| Patient.address[0].country[0] | US |
| Patient.address[0].period[0].start[0] | 2016-12-06 |
| Patient.address[0].period[0].end[0] | 2020-07-22 |
| Patient.address[1].line[0] | 183 MOUNTAIN VIEW ST |
| Patient.address[1].city[0] | MIAMI |
| Patient.address[1].state[0] | FL |
| Patient.address[1].postalCode[0] | 74048 |
| Patient.address[1].country[0] | US |
| Patient.address[1].period[0].start[0] | 2020-07-22 |
| Patient.communication[0].language[0].coding[0].system[0] | urn:ietf:bcp:47 |
| Patient.communication[0].language[0].coding[0].code[0] | en |
| Patient.communication[0].language[0].coding[0].display[0] | English |
| Patient.communication[0].language[0].text[0] | English |
| Patient.communication[0].preferred[0] | True |

