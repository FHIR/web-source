# package:fhir.onc.bhp@0.2.0 | example-fl-medicaid-example-1 - FHIR R4

## Example Organization: fl-medicaid-example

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
fl-medicaid-example-1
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
urn:oid:2.16.840.1.113883.6.300
"
,

"
value
"
: 
"
55555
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
"
Florida MyACCESS - Medicaid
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
fl-medicaid-example-1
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
identifier
>

<
system
value
=
"
urn:oid:2.16.840.1.113883.6.300
"
 />

<
value
value
=
"
55555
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
value
=
"
Florida MyACCESS - Medicaid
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
| Organization.id[0] | fl-medicaid-example-1 |
| Organization.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization|6.1.0 |
| Organization.identifier[0].system[0] | urn:oid:2.16.840.1.113883.6.300 |
| Organization.identifier[0].value[0] | 55555 |
| Organization.active[0] | True |
| Organization.name[0] | Florida MyACCESS - Medicaid |
| Organization.telecom[0].system[0] | phone |
| Organization.telecom[0].value[0] | (+1) 734-677-7777 |
| Organization.address[0].line[0] | 3300 WASHTENAW AVE STE 227 |
| Organization.address[0].city[0] | MIAMI |
| Organization.address[0].state[0] | FL |
| Organization.address[0].postalCode[0] | 01002 |
| Organization.address[0].country[0] | USA |

