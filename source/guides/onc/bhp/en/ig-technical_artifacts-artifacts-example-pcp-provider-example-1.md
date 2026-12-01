# package:fhir.onc.bhp@0.2.0 | example-pcp-provider-example-1 - FHIR R4

## Example Practitioner: pcp-provider-example

{

"
resourceType
"
: 
"
Practitioner
"
,

"
id
"
: 
"
pcp-provider-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-practitioner|6.1.0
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
system
"
: 
"
http://ncsbn.org/identifier/example-system
"
,

"
value
"
: 
"
2233551235
"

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
family
"
: 
"
Family
"
,

"
given
"
: 
[

"
Doc
"

]
,

"
prefix
"
: 
[

"
Dr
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
999-999-9999
"
,

"
use
"
: 
"
work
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
doc.family@example.com
"

}

]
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
work
"
,

"
line
"
: 
[

"
444 Main Street
"

]
,

"
city
"
: 
"
Miami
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
33102
"

}

]

}

<
Practitioner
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
pcp-provider-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-practitioner|6.1.0
"
 />

</
meta
>

<
identifier
>

<
system
value
=
"
http://ncsbn.org/identifier/example-system
"
 />

<
value
value
=
"
2233551235
"
 />

</
identifier
>

<
name
>

<
family
value
=
"
Family
"
 />

<
given
value
=
"
Doc
"
 />

<
prefix
value
=
"
Dr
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
999-999-9999
"
 />

<
use
value
=
"
work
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
doc.family@example.com
"
 />

</
telecom
>

<
address
>

<
use
value
=
"
work
"
 />

<
line
value
=
"
444 Main Street
"
 />

<
city
value
=
"
Miami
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
33102
"
 />

</
address
>

</
Practitioner
>


| | |
| :--- | :--- |
| Practitioner.id[0] | pcp-provider-example-1 |
| Practitioner.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-practitioner|6.1.0 |
| Practitioner.identifier[0].system[0] | http://ncsbn.org/identifier/example-system |
| Practitioner.identifier[0].value[0] | 2233551235 |
| Practitioner.name[0].family[0] | Family |
| Practitioner.name[0].given[0] | Doc |
| Practitioner.name[0].prefix[0] | Dr |
| Practitioner.telecom[0].system[0] | phone |
| Practitioner.telecom[0].value[0] | 999-999-9999 |
| Practitioner.telecom[0].use[0] | work |
| Practitioner.telecom[1].system[0] | email |
| Practitioner.telecom[1].value[0] | doc.family@example.com |
| Practitioner.address[0].use[0] | work |
| Practitioner.address[0].line[0] | 444 Main Street |
| Practitioner.address[0].city[0] | Miami |
| Practitioner.address[0].state[0] | FL |
| Practitioner.address[0].postalCode[0] | 33102 |

