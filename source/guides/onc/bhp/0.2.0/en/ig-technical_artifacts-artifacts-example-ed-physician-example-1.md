# package:fhir.onc.bhp@0.2.0 | example-ed-physician-example-1 - FHIR R4

## Example Practitioner: ed-physician-example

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
ed-physician-example-1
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
http://hl7.org/fhir/sid/us-npi
"
,

"
value
"
: 
"
9941339100
"

}
,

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
9941339100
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
Owl
"
,

"
given
"
: 
[

"
Wise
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
email
"
,

"
value
"
: 
"
Wise.owl@MassGenExample.net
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
1003 HEALTHCARE DR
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
01002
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
ed-physician-example-1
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
http://hl7.org/fhir/sid/us-npi
"
 />

<
value
value
=
"
9941339100
"
 />

</
identifier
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
9941339100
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
Owl
"
 />

<
given
value
=
"
Wise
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
email
"
 />

<
value
value
=
"
Wise.owl@MassGenExample.net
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
1003 HEALTHCARE DR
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
01002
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
| Practitioner.id[0] | ed-physician-example-1 |
| Practitioner.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-practitioner|6.1.0 |
| Practitioner.identifier[0].system[0] | http://hl7.org/fhir/sid/us-npi |
| Practitioner.identifier[0].value[0] | 9941339100 |
| Practitioner.identifier[1].system[0] | http://ncsbn.org/identifier/example-system |
| Practitioner.identifier[1].value[0] | 9941339100 |
| Practitioner.name[0].family[0] | Owl |
| Practitioner.name[0].given[0] | Wise |
| Practitioner.name[0].prefix[0] | Dr |
| Practitioner.telecom[0].system[0] | email |
| Practitioner.telecom[0].value[0] | Wise.owl@MassGenExample.net |
| Practitioner.telecom[0].use[0] | work |
| Practitioner.address[0].use[0] | work |
| Practitioner.address[0].line[0] | 1003 HEALTHCARE DR |
| Practitioner.address[0].city[0] | Miami |
| Practitioner.address[0].state[0] | FL |
| Practitioner.address[0].postalCode[0] | 01002 |

