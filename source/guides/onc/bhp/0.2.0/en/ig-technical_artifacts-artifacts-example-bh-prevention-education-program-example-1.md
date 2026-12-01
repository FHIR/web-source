# package:fhir.onc.bhp@0.2.0 | example-bh-prevention-education-program-example-1 - FHIR R4

## Example Procedure: bh-prevention-education-program-example

{

"
resourceType
"
: 
"
Procedure
"
,

"
id
"
: 
"
bh-prevention-education-program-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-procedure|6.1.0
"

]

}
,

"
basedOn
"
: 
[

{

"
reference
"
: 
"
ServiceRequest-peer-mentoring-example-1
"

}

]
,

"
status
"
: 
"
completed
"
,

"
code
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
https://www.cms.gov/Medicare/Coding/HCPCSReleaseCodeSets
"
,

"
code
"
: 
"
H0025
"
,

"
display
"
: 
"
Behavioral health prevention education service (delivery of services with target population to affect knowledge, attitude and/or behavior)
"

}

]
,

"
text
"
: 
"
Behavioral Health Prevention Education
"

}
,

"
subject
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
performedDateTime
"
: 
"
2024-03-23
"

}

<
Procedure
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
bh-prevention-education-program-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-procedure|6.1.0
"
 />

</
meta
>

<
basedOn
>

<
reference
value
=
"
ServiceRequest-peer-mentoring-example-1
"
 />

</
basedOn
>

<
status
value
=
"
completed
"
 />

<
code
>

<
coding
>

<
system
value
=
"
https://www.cms.gov/Medicare/Coding/HCPCSReleaseCodeSets
"
 />

<
code
value
=
"
H0025
"
 />

<
display
value
=
"
Behavioral health prevention education service (delivery of services with target population to affect knowledge, attitude and/or behavior)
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
Behavioral Health Prevention Education
"
 />

</
code
>

<
subject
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
subject
>

<
performedDateTime
value
=
"
2024-03-23
"
 />

</
Procedure
>


| | |
| :--- | :--- |
| Procedure.id[0] | bh-prevention-education-program-example-1 |
| Procedure.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-procedure|6.1.0 |
| Procedure.basedOn[0].reference[0] | ServiceRequest-peer-mentoring-example-1 |
| Procedure.status[0] | completed |
| Procedure.code[0].coding[0].system[0] | https://www.cms.gov/Medicare/Coding/HCPCSReleaseCodeSets |
| Procedure.code[0].coding[0].code[0] | H0025 |
| Procedure.code[0].coding[0].display[0] | Behavioral health prevention education service (delivery of services with target population to affect knowledge, attitude and/or behavior) |
| Procedure.code[0].text[0] | Behavioral Health Prevention Education |
| Procedure.subject[0].reference[0] | Patient/bh-patient-example |
| Procedure.subject[0].display[0] | James Wolff |
| Procedure.performed[0] | 2024-03-23 |

