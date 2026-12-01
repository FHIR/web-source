# package:fhir.onc.bhp@0.2.0 | example-medicaid-coverage-example-1 - FHIR R4

## Example Coverage: medicaid-coverage-example

{

"
resourceType
"
: 
"
Coverage
"
,

"
id
"
: 
"
medicaid-coverage-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-coverage|6.1.0
"

]

}
,

"
identifier
"
: 
[

{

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
MB
"
,

"
display
"
: 
"
Member Number
"

}

]

}
,

"
system
"
: 
"
http://example.org/fhir/memberidentifier
"
,

"
value
"
: 
"
88800933501
"

}

]
,

"
status
"
: 
"
active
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
https://nahdo.org/sopt
"
,

"
code
"
: 
"
2
"
,

"
display
"
: 
"
Medicaid
"

}

]
,

"
text
"
: 
"
Medicaid
"

}
,

"
subscriberId
"
: 
"
888009335
"
,

"
beneficiary
"
: 
{

"
reference
"
: 
"
Patient/bh-patient-example
"

}
,

"
relationship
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
http://terminology.hl7.org/CodeSystem/subscriber-relationship
"
,

"
code
"
: 
"
self
"

}

]
,

"
text
"
: 
"
Self
"

}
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
2024-01-01
"

}
,

"
payor
"
: 
[

{

"
reference
"
: 
"
Organization/fl-medicaid-example-1
"
,

"
display
"
: 
"
MyACCESS - Florida Medicaid
"

}

]
,

"
class
"
: 
[

{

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
http://terminology.hl7.org/CodeSystem/coverage-class
"
,

"
code
"
: 
"
group
"
,

"
display
"
: 
"
Group
"

}

]
,

"
text
"
: 
"
Group
"

}
,

"
value
"
: 
"
Union Group Plan
"

}

]

}

<
Coverage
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
medicaid-coverage-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-coverage|6.1.0
"
 />

</
meta
>

<
identifier
>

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
MB
"
 />

<
display
value
=
"
Member Number
"
 />

</
coding
>

</
type
>

<
system
value
=
"
http://example.org/fhir/memberidentifier
"
 />

<
value
value
=
"
88800933501
"
 />

</
identifier
>

<
status
value
=
"
active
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
https://nahdo.org/sopt
"
 />

<
code
value
=
"
2
"
 />

<
display
value
=
"
Medicaid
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
Medicaid
"
 />

</
type
>

<
subscriberId
value
=
"
888009335
"
 />

<
beneficiary
>

<
reference
value
=
"
Patient/bh-patient-example
"
 />

</
beneficiary
>

<
relationship
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/subscriber-relationship
"
 />

<
code
value
=
"
self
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
Self
"
 />

</
relationship
>

<
period
>

<
start
value
=
"
2024-01-01
"
 />

</
period
>

<
payor
>

<
reference
value
=
"
Organization/fl-medicaid-example-1
"
 />

<
display
value
=
"
MyACCESS - Florida Medicaid
"
 />

</
payor
>

<
class
>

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
http://terminology.hl7.org/CodeSystem/coverage-class
"
 />

<
code
value
=
"
group
"
 />

<
display
value
=
"
Group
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
Group
"
 />

</
type
>

<
value
value
=
"
Union Group Plan
"
 />

</
class
>

</
Coverage
>


| | |
| :--- | :--- |
| Coverage.id[0] | medicaid-coverage-example-1 |
| Coverage.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-coverage|6.1.0 |
| Coverage.identifier[0].type[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v2-0203 |
| Coverage.identifier[0].type[0].coding[0].code[0] | MB |
| Coverage.identifier[0].type[0].coding[0].display[0] | Member Number |
| Coverage.identifier[0].system[0] | http://example.org/fhir/memberidentifier |
| Coverage.identifier[0].value[0] | 88800933501 |
| Coverage.status[0] | active |
| Coverage.type[0].coding[0].system[0] | https://nahdo.org/sopt |
| Coverage.type[0].coding[0].code[0] | 2 |
| Coverage.type[0].coding[0].display[0] | Medicaid |
| Coverage.type[0].text[0] | Medicaid |
| Coverage.subscriberId[0] | 888009335 |
| Coverage.beneficiary[0].reference[0] | Patient/bh-patient-example |
| Coverage.relationship[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/subscriber-relationship |
| Coverage.relationship[0].coding[0].code[0] | self |
| Coverage.relationship[0].text[0] | Self |
| Coverage.period[0].start[0] | 2024-01-01 |
| Coverage.payor[0].reference[0] | Organization/fl-medicaid-example-1 |
| Coverage.payor[0].display[0] | MyACCESS - Florida Medicaid |
| Coverage.class[0].type[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/coverage-class |
| Coverage.class[0].type[0].coding[0].code[0] | group |
| Coverage.class[0].type[0].coding[0].display[0] | Group |
| Coverage.class[0].type[0].text[0] | Group |
| Coverage.class[0].value[0] | Union Group Plan |

