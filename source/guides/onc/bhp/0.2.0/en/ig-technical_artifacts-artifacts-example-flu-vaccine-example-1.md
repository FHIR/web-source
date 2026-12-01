# package:fhir.onc.bhp@0.2.0 | example-flu-vaccine-example-1 - FHIR R4

## Example Immunization: flu-vaccine-example

{

"
resourceType
"
: 
"
Immunization
"
,

"
id
"
: 
"
flu-vaccine-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-immunization|6.1.0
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
vaccineCode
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
http://hl7.org/fhir/sid/cvx
"
,

"
code
"
: 
"
197
"
,

"
display
"
: 
"
influenza, high-dose, quadrivalent
"

}
,

{

"
system
"
: 
"
http://hl7.org/fhir/sid/ndc
"
,

"
code
"
: 
"
49281012165
"
,

"
display
"
: 
"
FLUZONE High-Dose Quadrivalent Northern Hemisphere, 10 SYRINGE, GLASS in 1 PACKAGE (49281-121-65) > .7 mL in 1 SYRINGE, GLASS (49281-121-88) (package)
"

}

]
,

"
text
"
: 
"
influenza, high-dose, quadrivalent
"

}
,

"
patient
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
occurrenceDateTime
"
: 
"
2023-11-19T20:46:57+00:00
"

}

<
Immunization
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
flu-vaccine-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-immunization|6.1.0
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
vaccineCode
>

<
coding
>

<
system
value
=
"
http://hl7.org/fhir/sid/cvx
"
 />

<
code
value
=
"
197
"
 />

<
display
value
=
"
influenza, high-dose, quadrivalent
"
 />

</
coding
>

<
coding
>

<
system
value
=
"
http://hl7.org/fhir/sid/ndc
"
 />

<
code
value
=
"
49281012165
"
 />

<
display
value
=
"
FLUZONE High-Dose Quadrivalent Northern Hemisphere, 10 SYRINGE, GLASS in 1 PACKAGE (49281-121-65) > .7 mL in 1 SYRINGE, GLASS (49281-121-88) (package)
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
influenza, high-dose, quadrivalent
"
 />

</
vaccineCode
>

<
patient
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
patient
>

<
occurrenceDateTime
value
=
"
2023-11-19T20:46:57+00:00
"
 />

</
Immunization
>


| | |
| :--- | :--- |
| Immunization.id[0] | flu-vaccine-example-1 |
| Immunization.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-immunization|6.1.0 |
| Immunization.status[0] | completed |
| Immunization.vaccineCode[0].coding[0].system[0] | http://hl7.org/fhir/sid/cvx |
| Immunization.vaccineCode[0].coding[0].code[0] | 197 |
| Immunization.vaccineCode[0].coding[0].display[0] | influenza, high-dose, quadrivalent |
| Immunization.vaccineCode[0].coding[1].system[0] | http://hl7.org/fhir/sid/ndc |
| Immunization.vaccineCode[0].coding[1].code[0] | 49281012165 |
| Immunization.vaccineCode[0].coding[1].display[0] | FLUZONE High-Dose Quadrivalent Northern Hemisphere, 10 SYRINGE, GLASS in 1 PACKAGE (49281-121-65) > .7 mL in 1 SYRINGE, GLASS (49281-121-88) (package) |
| Immunization.vaccineCode[0].text[0] | influenza, high-dose, quadrivalent |
| Immunization.patient[0].reference[0] | Patient/bh-patient-example |
| Immunization.patient[0].display[0] | James Wolff |
| Immunization.occurrence[0] | 2023-11-19T20:46:57+00:00 |

