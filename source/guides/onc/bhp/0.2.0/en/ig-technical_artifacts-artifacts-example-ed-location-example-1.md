# package:fhir.onc.bhp@0.2.0 | example-ed-location-example-1 - FHIR R4

## Example Location: ed-location-example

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
ed-location-example-1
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
29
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
Florida General Hospital - Emergency Department
"
,

"
description
"
: 
"
Florida General Hospital - Emergency Department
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
ER
"
,

"
display
"
: 
"
Emergency room
"

}

]
,

"
text
"
: 
"
Emergency room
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
(+1) 734-677-7777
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
ed-location-example-1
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
29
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
Florida General Hospital - Emergency Department
"
 />

<
description
value
=
"
Florida General Hospital - Emergency Department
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
ER
"
 />

<
display
value
=
"
Emergency room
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
Emergency room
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
(+1) 734-677-7777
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
| Location.id[0] | ed-location-example-1 |
| Location.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-location|6.1.0 |
| Location.identifier[0].system[0] | http://www.acme.org/location |
| Location.identifier[0].value[0] | 29 |
| Location.status[0] | active |
| Location.name[0] | Florida General Hospital - Emergency Department |
| Location.description[0] | Florida General Hospital - Emergency Department |
| Location.type[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-RoleCode |
| Location.type[0].coding[0].code[0] | ER |
| Location.type[0].coding[0].display[0] | Emergency room |
| Location.type[0].text[0] | Emergency room |
| Location.telecom[0].system[0] | phone |
| Location.telecom[0].value[0] | (+1) 734-677-7777 |
| Location.address[0].line[0] | 1234 Beach Street |
| Location.address[0].city[0] | Miami |
| Location.address[0].state[0] | FL |
| Location.address[0].postalCode[0] | 33101 |
| Location.address[0].country[0] | USA |

