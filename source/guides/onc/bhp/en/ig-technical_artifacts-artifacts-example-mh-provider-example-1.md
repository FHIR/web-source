# package:fhir.onc.bhp@0.2.0 | example-mh-provider-example-1 - FHIR R4

## Example Organization: mh-provider-example

{

"
resourceType
"
: 
"
Organization
"
,

"
id
"
: 
"
mh-provider-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization|6.1.0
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
http://terminology.hl7.org/CodeSystem/organization-type
"
,

"
code
"
: 
"
prov
"
,

"
display
"
: 
"
Healthcare Provider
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
"
Florida Mental Health Provider Associates
"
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
[

{

"
line
"
: 
[

"
3300 WASHTENAW AVE STE 227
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
01002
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

]

}

<
Organization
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
mh-provider-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization|6.1.0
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
http://terminology.hl7.org/CodeSystem/organization-type
"
 />

<
code
value
=
"
prov
"
 />

<
display
value
=
"
Healthcare Provider
"
 />

</
coding
>

</
type
>

<
name
value
=
"
Florida Mental Health Provider Associates
"
 />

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
3300 WASHTENAW AVE STE 227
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
01002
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
Organization
>


| | |
| :--- | :--- |
| Organization.id[0] | mh-provider-example-1 |
| Organization.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization|6.1.0 |
| Organization.active[0] | True |
| Organization.type[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/organization-type |
| Organization.type[0].coding[0].code[0] | prov |
| Organization.type[0].coding[0].display[0] | Healthcare Provider |
| Organization.name[0] | Florida Mental Health Provider Associates |
| Organization.telecom[0].system[0] | phone |
| Organization.telecom[0].value[0] | (+1) 734-677-7777 |
| Organization.address[0].line[0] | 3300 WASHTENAW AVE STE 227 |
| Organization.address[0].city[0] | MIAMI |
| Organization.address[0].state[0] | FL |
| Organization.address[0].postalCode[0] | 01002 |
| Organization.address[0].country[0] | USA |

