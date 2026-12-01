# package:fhir.onc.bhp@0.2.0 | example-alcohol-prevetion-education-example-1 - FHIR R4

## Example Procedure: alcohol-prevetion-education-example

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
alcohol-prevetion-education-example-1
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
424407005
"
,

"
display
"
: 
"
Substance use cessation education, guidance, and counseling (procedure)
"

}

]
,

"
text
"
: 
"
Substance use cessation education, guidance, and counseling (procedure)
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
alcohol-prevetion-education-example-1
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
424407005
"
 />

<
display
value
=
"
Substance use cessation education, guidance, and counseling (procedure)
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
Substance use cessation education, guidance, and counseling (procedure)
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
| Procedure.id[0] | alcohol-prevetion-education-example-1 |
| Procedure.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-procedure|6.1.0 |
| Procedure.status[0] | completed |
| Procedure.code[0].coding[0].system[0] | http://snomed.info/sct |
| Procedure.code[0].coding[0].code[0] | 424407005 |
| Procedure.code[0].coding[0].display[0] | Substance use cessation education, guidance, and counseling (procedure) |
| Procedure.code[0].text[0] | Substance use cessation education, guidance, and counseling (procedure) |
| Procedure.subject[0].reference[0] | Patient/bh-patient-example |
| Procedure.subject[0].display[0] | James Wolff |
| Procedure.performed[0] | 2024-03-23 |

