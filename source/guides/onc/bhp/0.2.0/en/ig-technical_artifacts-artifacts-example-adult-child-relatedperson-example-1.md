# package:fhir.onc.bhp@0.2.0 | example-adult-child-relatedperson-example-1 - FHIR R4

## Example RelatedPerson: adult-child-relatedperson-example

{

"
resourceType
"
: 
"
RelatedPerson
"
,

"
id
"
: 
"
adult-child-relatedperson-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-relatedperson|6.1.0
"

]

}
,

"
active
"
: 
true
,

"
patient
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
,

"
display
"
: 
"
James Wolff
"

}
,

"
relationship
"
: 
[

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
http://terminology.hl7.org/CodeSystem/v3-RoleCode
"
,

"
code
"
: 
"
CHILD
"
,

"
display
"
: 
"
child
"

}

]

}

]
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
Sarah
"

]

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
sarah.wolff@example.com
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

]
,

"
birthDate
"
: 
"
1996-01-28
"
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
home
"
,

"
line
"
: 
[

"
80A VILLAGE ST
"

]
,

"
city
"
: 
"
NEW HOLLAND
"
,

"
state
"
: 
"
PA
"
,

"
postalCode
"
: 
"
17557
"

}

]

}

<
RelatedPerson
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
adult-child-relatedperson-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-relatedperson|6.1.0
"
 />

</
meta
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
patient
>

<
reference
value
=
"
Patient/bh-patient-example
"
 />

<
display
value
=
"
James Wolff
"
 />

</
patient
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
http://terminology.hl7.org/CodeSystem/v3-RoleCode
"
 />

<
code
value
=
"
CHILD
"
 />

<
display
value
=
"
child
"
 />

</
coding
>

</
relationship
>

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
Sarah
"
 />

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
sarah.wolff@example.com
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
birthDate
value
=
"
1996-01-28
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
home
"
 />

<
line
value
=
"
80A VILLAGE ST
"
 />

<
city
value
=
"
NEW HOLLAND
"
 />

<
state
value
=
"
PA
"
 />

<
postalCode
value
=
"
17557
"
 />

</
address
>

</
RelatedPerson
>


| | |
| :--- | :--- |
| RelatedPerson.id[0] | adult-child-relatedperson-example-1 |
| RelatedPerson.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-relatedperson|6.1.0 |
| RelatedPerson.active[0] | True |
| RelatedPerson.patient[0].reference[0] | Patient/bh-patient-example |
| RelatedPerson.patient[0].display[0] | James Wolff |
| RelatedPerson.relationship[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-RoleCode |
| RelatedPerson.relationship[0].coding[0].code[0] | CHILD |
| RelatedPerson.relationship[0].coding[0].display[0] | child |
| RelatedPerson.name[0].use[0] | official |
| RelatedPerson.name[0].family[0] | Wolff |
| RelatedPerson.name[0].given[0] | Sarah |
| RelatedPerson.telecom[0].system[0] | phone |
| RelatedPerson.telecom[0].value[0] | 555-555-5555 |
| RelatedPerson.telecom[0].use[0] | home |
| RelatedPerson.telecom[1].system[0] | email |
| RelatedPerson.telecom[1].value[0] | sarah.wolff@example.com |
| RelatedPerson.telecom[1].use[0] | home |
| RelatedPerson.birthDate[0] | 1996-01-28 |
| RelatedPerson.address[0].use[0] | home |
| RelatedPerson.address[0].line[0] | 80A VILLAGE ST |
| RelatedPerson.address[0].city[0] | NEW HOLLAND |
| RelatedPerson.address[0].state[0] | PA |
| RelatedPerson.address[0].postalCode[0] | 17557 |

