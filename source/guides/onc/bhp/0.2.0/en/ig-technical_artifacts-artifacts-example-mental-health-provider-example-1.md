# package:fhir.onc.bhp@0.2.0 | example-mental-health-provider-example-1 - FHIR R4

## Example Practitioner: mental-health-provider-example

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
mental-health-provider-example-1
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
5516813518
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
Cravensworth
"
,

"
given
"
: 
[

"
Lazslo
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
lazslo.cravensworth@hospital.net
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
333 Main Street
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
mental-health-provider-example-1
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
5516813518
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
Cravensworth
"
 />

<
given
value
=
"
Lazslo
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
lazslo.cravensworth@hospital.net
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
333 Main Street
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
| Practitioner.id[0] | mental-health-provider-example-1 |
| Practitioner.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-practitioner|6.1.0 |
| Practitioner.identifier[0].system[0] | http://ncsbn.org/identifier/example-system |
| Practitioner.identifier[0].value[0] | 5516813518 |
| Practitioner.name[0].family[0] | Cravensworth |
| Practitioner.name[0].given[0] | Lazslo |
| Practitioner.name[0].prefix[0] | Dr |
| Practitioner.telecom[0].system[0] | email |
| Practitioner.telecom[0].value[0] | lazslo.cravensworth@hospital.net |
| Practitioner.telecom[0].use[0] | work |
| Practitioner.address[0].use[0] | work |
| Practitioner.address[0].line[0] | 333 Main Street |
| Practitioner.address[0].city[0] | Miami |
| Practitioner.address[0].state[0] | FL |
| Practitioner.address[0].postalCode[0] | 01002 |

