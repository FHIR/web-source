# package:fhir.onc.bhp@0.2.0 | example-bupropion-dispense-example-1 - FHIR R4

## Example MedicationDispense: bupropion-dispense-example

{

"
resourceType
"
: 
"
MedicationDispense
"
,

"
id
"
: 
"
bupropion-dispense-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationdispense|6.1.0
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
medicationCodeableConcept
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
http://www.nlm.nih.gov/research/umls/rxnorm
"
,

"
code
"
: 
"
993532
"
,

"
display
"
: 
"
bupropion hydrochloride 200 MG
"

}

]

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
quantity
"
: 
{

"
value
"
: 
30
,

"
unit
"
: 
"
pills
"
,

"
system
"
: 
"
http://unitsofmeasure.org
"

}
,

"
whenHandedOver
"
: 
"
2016-12-08T06:38:52Z
"
,

"
dosageInstruction
"
: 
[

{

"
text
"
: 
"
200 mg daily
"

}

]

}

<
MedicationDispense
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
bupropion-dispense-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationdispense|6.1.0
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
medicationCodeableConcept
>

<
coding
>

<
system
value
=
"
http://www.nlm.nih.gov/research/umls/rxnorm
"
 />

<
code
value
=
"
993532
"
 />

<
display
value
=
"
bupropion hydrochloride 200 MG
"
 />

</
coding
>

</
medicationCodeableConcept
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
quantity
>

<
value
value
=
"
30
"
 />

<
unit
value
=
"
pills
"
 />

<
system
value
=
"
http://unitsofmeasure.org
"
 />

</
quantity
>

<
whenHandedOver
value
=
"
2016-12-08T06:38:52Z
"
 />

<
dosageInstruction
>

<
text
value
=
"
200 mg daily
"
 />

</
dosageInstruction
>

</
MedicationDispense
>


| | |
| :--- | :--- |
| MedicationDispense.id[0] | bupropion-dispense-example-1 |
| MedicationDispense.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationdispense|6.1.0 |
| MedicationDispense.status[0] | completed |
| MedicationDispense.medication[0].coding[0].system[0] | http://www.nlm.nih.gov/research/umls/rxnorm |
| MedicationDispense.medication[0].coding[0].code[0] | 993532 |
| MedicationDispense.medication[0].coding[0].display[0] | bupropion hydrochloride 200 MG |
| MedicationDispense.subject[0].reference[0] | Patient/bh-patient-example |
| MedicationDispense.subject[0].display[0] | James Wolff |
| MedicationDispense.quantity[0].value[0] | 30 |
| MedicationDispense.quantity[0].unit[0] | pills |
| MedicationDispense.quantity[0].system[0] | http://unitsofmeasure.org |
| MedicationDispense.whenHandedOver[0] | 2016-12-08T06:38:52Z |
| MedicationDispense.dosageInstruction[0].text[0] | 200 mg daily |

