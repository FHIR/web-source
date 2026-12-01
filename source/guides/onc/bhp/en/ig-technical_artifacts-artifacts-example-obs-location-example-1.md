# package:fhir.onc.bhp@0.2.0 | example-obs-location-example-1 - FHIR R4

## Example Location: obs-location-example

{

"
resourceType
"
: 
"
Location
"
,

"
id
"
: 
"
obs-location-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-location|6.1.0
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
http://www.acme.org/location
"
,

"
value
"
: 
"
30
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
name
"
: 
"
Florida General Hospital - Observation
"
,

"
description
"
: 
"
Florida General Hospital - Observation bed
"
,

"
type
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
HOSP
"
,

"
display
"
: 
"
Hospital
"

}

]
,

"
text
"
: 
"
Hospital bed
"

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
(+1) 734-677-8888
"

}

]
,

"
address
"
: 
{

"
line
"
: 
[

"
1234 Beach Street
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
33101
"
,

"
country
"
: 
"
USA
"

}

}

<
Location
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
obs-location-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-location|6.1.0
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
http://www.acme.org/location
"
 />

<
value
value
=
"
30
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
name
value
=
"
Florida General Hospital - Observation
"
 />

<
description
value
=
"
Florida General Hospital - Observation bed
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
http://terminology.hl7.org/CodeSystem/v3-RoleCode
"
 />

<
code
value
=
"
HOSP
"
 />

<
display
value
=
"
Hospital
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
Hospital bed
"
 />

</
type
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
(+1) 734-677-8888
"
 />

</
telecom
>

<
address
>

<
line
value
=
"
1234 Beach Street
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
33101
"
 />

<
country
value
=
"
USA
"
 />

</
address
>

</
Location
>


| | |
| :--- | :--- |
| Location.id[0] | obs-location-example-1 |
| Location.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-location|6.1.0 |
| Location.identifier[0].system[0] | http://www.acme.org/location |
| Location.identifier[0].value[0] | 30 |
| Location.status[0] | active |
| Location.name[0] | Florida General Hospital - Observation |
| Location.description[0] | Florida General Hospital - Observation bed |
| Location.type[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-RoleCode |
| Location.type[0].coding[0].code[0] | HOSP |
| Location.type[0].coding[0].display[0] | Hospital |
| Location.type[0].text[0] | Hospital bed |
| Location.telecom[0].system[0] | phone |
| Location.telecom[0].value[0] | (+1) 734-677-8888 |
| Location.address[0].line[0] | 1234 Beach Street |
| Location.address[0].city[0] | Miami |
| Location.address[0].state[0] | FL |
| Location.address[0].postalCode[0] | 33101 |
| Location.address[0].country[0] | USA |

