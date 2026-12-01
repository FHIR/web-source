# package:fhir.onc.bhp@0.2.0 | example-harm-reduction-example-1 - FHIR R4

## Example Procedure: harm-reduction-example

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
harm-reduction-example-1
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
http://snomed.info/sct
"
,

"
code
"
: 
"
720175009
"
,

"
display
"
: 
"
Alcohol harm reduction program (regime/therapy)
"

}

]
,

"
text
"
: 
"
Alcohol harm reduction program (regime/therapy)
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
harm-reduction-example-1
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
http://snomed.info/sct
"
 />

<
code
value
=
"
720175009
"
 />

<
display
value
=
"
Alcohol harm reduction program (regime/therapy)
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
Alcohol harm reduction program (regime/therapy)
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
| Procedure.id[0] | harm-reduction-example-1 |
| Procedure.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-procedure|6.1.0 |
| Procedure.status[0] | completed |
| Procedure.code[0].coding[0].system[0] | http://snomed.info/sct |
| Procedure.code[0].coding[0].code[0] | 720175009 |
| Procedure.code[0].coding[0].display[0] | Alcohol harm reduction program (regime/therapy) |
| Procedure.code[0].text[0] | Alcohol harm reduction program (regime/therapy) |
| Procedure.subject[0].reference[0] | Patient/bh-patient-example |
| Procedure.subject[0].display[0] | James Wolff |
| Procedure.performed[0] | 2024-03-23 |

