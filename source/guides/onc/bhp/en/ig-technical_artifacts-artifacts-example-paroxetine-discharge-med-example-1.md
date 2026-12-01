# package:fhir.onc.bhp@0.2.0 | example-paroxetine-discharge-med-example-1 - FHIR R4

## Example MedicationRequest: paroxetine-discharge-med-example

{

"
resourceType
"
: 
"
MedicationRequest
"
,

"
id
"
: 
"
paroxetine-discharge-med-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0
"

]

}
,

"
extension
"
: 
[

{

"
extension
"
: 
[

{

"
url
"
: 
"
medicationAdherence
"
,

"
valueCodeableConcept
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
702565001
"
,

"
display
"
: 
"
Non-compliance of drug therapy (finding)
"

}

]
,

"
text
"
: 
"
Non-compliance of drug therapy (finding)
"

}

}
,

{

"
url
"
: 
"
dateAsserted
"
,

"
valueDateTime
"
: 
"
2024-02-01T08:15:49.449Z
"

}
,

{

"
url
"
: 
"
informationSource
"
,

"
valueCodeableConcept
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
116154003
"
,

"
display
"
: 
"
Patient (person)
"

}

]

}

}
,

{

"
url
"
: 
"
informationSource
"
,

"
valueCodeableConcept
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
https://www.cdc.gov/nhsn/cdaportal/terminology/codesystem/hsloc.html
"
,

"
code
"
: 
"
1179-1
"
,

"
display
"
: 
"
Pharmacy
"

}

]

}

}

]
,

"
url
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication-adherence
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
intent
"
: 
"
order
"
,

"
category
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
http://terminology.hl7.org/CodeSystem/medicationrequest-category
"
,

"
code
"
: 
"
discharge
"
,

"
display
"
: 
"
Discharge
"

}

]

}

]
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
1738483
"
,

"
display
"
: 
"
paroxetine hydrochloride 10 MG Oral Tablet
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
encounter
"
: 
{

"
reference
"
: 
"
Encounter/ed-encounter-example-1
"
,

"
display
"
: 
"
Emergency Department
"

}
,

"
requester
"
: 
{

"
reference
"
: 
"
Practitioner/mental-health-provider-example-1
"
,

"
display
"
: 
"
Dr. Lazslo Cravensworth
"

}
,

"
reasonReference
"
: 
[

{

"
reference
"
: 
"
Condition/depression-condition-example-1
"

}

]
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
Take 1 tablet daily
"

}

]
,

"
dispenseRequest
"
: 
{

"
numberOfRepeatsAllowed
"
: 
3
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
mg
"
,

"
system
"
: 
"
http://unitsofmeasure.org
"
,

"
code
"
: 
"
mg
"

}

}

}

<
MedicationRequest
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
paroxetine-discharge-med-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0
"
 />

</
meta
>

<
extension
url
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication-adherence
"
>

<
extension
url
=
"
medicationAdherence
"
>

<
valueCodeableConcept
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
702565001
"
 />

<
display
value
=
"
Non-compliance of drug therapy (finding)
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
Non-compliance of drug therapy (finding)
"
 />

</
valueCodeableConcept
>

</
extension
>

<
extension
url
=
"
dateAsserted
"
>

<
valueDateTime
value
=
"
2024-02-01T08:15:49.449Z
"
 />

</
extension
>

<
extension
url
=
"
informationSource
"
>

<
valueCodeableConcept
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
116154003
"
 />

<
display
value
=
"
Patient (person)
"
 />

</
coding
>

</
valueCodeableConcept
>

</
extension
>

<
extension
url
=
"
informationSource
"
>

<
valueCodeableConcept
>

<
coding
>

<
system
value
=
"
https://www.cdc.gov/nhsn/cdaportal/terminology/codesystem/hsloc.html
"
 />

<
code
value
=
"
1179-1
"
 />

<
display
value
=
"
Pharmacy
"
 />

</
coding
>

</
valueCodeableConcept
>

</
extension
>

</
extension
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
intent
value
=
"
order
"
 />

<
category
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/medicationrequest-category
"
 />

<
code
value
=
"
discharge
"
 />

<
display
value
=
"
Discharge
"
 />

</
coding
>

</
category
>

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
1738483
"
 />

<
display
value
=
"
paroxetine hydrochloride 10 MG Oral Tablet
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
encounter
>

<
reference
value
=
"
Encounter/ed-encounter-example-1
"
 />

<
display
value
=
"
Emergency Department
"
 />

</
encounter
>

<
requester
>

<
reference
value
=
"
Practitioner/mental-health-provider-example-1
"
 />

<
display
value
=
"
Dr. Lazslo Cravensworth
"
 />

</
requester
>

<
reasonReference
>

<
reference
value
=
"
Condition/depression-condition-example-1
"
 />

</
reasonReference
>

<
dosageInstruction
>

<
text
value
=
"
Take 1 tablet daily
"
 />

</
dosageInstruction
>

<
dispenseRequest
>

<
numberOfRepeatsAllowed
value
=
"
3
"
 />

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
mg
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

<
code
value
=
"
mg
"
 />

</
quantity
>

</
dispenseRequest
>

</
MedicationRequest
>


| | |
| :--- | :--- |
| MedicationRequest.id[0] | paroxetine-discharge-med-example-1 |
| MedicationRequest.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0 |
| MedicationRequest.extension[0].extension[0].url[0] | medicationAdherence |
| MedicationRequest.extension[0].extension[0].value[0].coding[0].system[0] | http://snomed.info/sct |
| MedicationRequest.extension[0].extension[0].value[0].coding[0].code[0] | 702565001 |
| MedicationRequest.extension[0].extension[0].value[0].coding[0].display[0] | Non-compliance of drug therapy (finding) |
| MedicationRequest.extension[0].extension[0].value[0].text[0] | Non-compliance of drug therapy (finding) |
| MedicationRequest.extension[0].extension[1].url[0] | dateAsserted |
| MedicationRequest.extension[0].extension[1].value[0] | 2024-02-01T08:15:49.449Z |
| MedicationRequest.extension[0].extension[2].url[0] | informationSource |
| MedicationRequest.extension[0].extension[2].value[0].coding[0].system[0] | http://snomed.info/sct |
| MedicationRequest.extension[0].extension[2].value[0].coding[0].code[0] | 116154003 |
| MedicationRequest.extension[0].extension[2].value[0].coding[0].display[0] | Patient (person) |
| MedicationRequest.extension[0].extension[3].url[0] | informationSource |
| MedicationRequest.extension[0].extension[3].value[0].coding[0].system[0] | https://www.cdc.gov/nhsn/cdaportal/terminology/codesystem/hsloc.html |
| MedicationRequest.extension[0].extension[3].value[0].coding[0].code[0] | 1179-1 |
| MedicationRequest.extension[0].extension[3].value[0].coding[0].display[0] | Pharmacy |
| MedicationRequest.extension[0].url[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication-adherence |
| MedicationRequest.status[0] | completed |
| MedicationRequest.intent[0] | order |
| MedicationRequest.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/medicationrequest-category |
| MedicationRequest.category[0].coding[0].code[0] | discharge |
| MedicationRequest.category[0].coding[0].display[0] | Discharge |
| MedicationRequest.medication[0].coding[0].system[0] | http://www.nlm.nih.gov/research/umls/rxnorm |
| MedicationRequest.medication[0].coding[0].code[0] | 1738483 |
| MedicationRequest.medication[0].coding[0].display[0] | paroxetine hydrochloride 10 MG Oral Tablet |
| MedicationRequest.subject[0].reference[0] | Patient/bh-patient-example |
| MedicationRequest.subject[0].display[0] | James Wolff |
| MedicationRequest.encounter[0].reference[0] | Encounter/ed-encounter-example-1 |
| MedicationRequest.encounter[0].display[0] | Emergency Department |
| MedicationRequest.requester[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| MedicationRequest.requester[0].display[0] | Dr. Lazslo Cravensworth |
| MedicationRequest.reasonReference[0].reference[0] | Condition/depression-condition-example-1 |
| MedicationRequest.dosageInstruction[0].text[0] | Take 1 tablet daily |
| MedicationRequest.dispenseRequest[0].numberOfRepeatsAllowed[0] | 3 |
| MedicationRequest.dispenseRequest[0].quantity[0].value[0] | 30 |
| MedicationRequest.dispenseRequest[0].quantity[0].unit[0] | mg |
| MedicationRequest.dispenseRequest[0].quantity[0].system[0] | http://unitsofmeasure.org |
| MedicationRequest.dispenseRequest[0].quantity[0].code[0] | mg |

