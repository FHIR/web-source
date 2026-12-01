# package:fhir.onc.bhp@0.2.0 | example-food-insecurity-example-1 - FHIR R4

## Example Goal: food-insecurity-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.resourceType)
"
: 
"
Goal
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.id)
"
: 
"
food-insecurity-example-1
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Goal
"

]

}
,

"
[lifecycleStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.lifecycleStatus)
"
: 
"
active
"
,

"
[achievementStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding.system)
"
: 
"
http://terminology.hl7.org/CodeSystem/goal-achievement
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding.code)
"
: 
"
improving
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding.display)
"
: 
"
Improving
"

}

]

}
,

"
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category)
"
: 
[

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding.system)
"
: 
"
http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding.code)
"
: 
"
food-insecurity
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding.display)
"
: 
"
Food Insecurity
"

}

]

}

]
,

"
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding.system)
"
: 
"
http://snomed.info/sct
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding.code)
"
: 
"
1078229009
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding.display)
"
: 
"
Food security
"

}

]

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.subject.display)
"
: 
"
James Wolff
"

}
,

"
[target](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target)
"
: 
[

{

"
[measure](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding.code)
"
: 
"
88124-3
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding.display)
"
: 
"
Food insecurity risk [HVS]
"

}

]

}
,

"
[detailCodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detailCodeableConcept)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detailCodeableConcept.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detailCodeableConcept.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detailCodeableConcept.coding.code)
"
: 
"
LA19983-8
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detailCodeableConcept.coding.display)
"
: 
"
No risk
"

}

]

}
,

"
[dueDate](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.dueDate)
"
: 
"
2025-12-10
"

}

]
,

"
[statusDate](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.statusDate)
"
: 
"
2024-02-01
"

}

<
[Goal](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.id)
value
=
"
food-insecurity-example-1
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.meta.profile)
value
=
"
http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Goal
"
 />

</
meta
>

<
[lifecycleStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.lifecycleStatus)
value
=
"
active
"
 />

<
[achievementStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding.system)
value
=
"
http://terminology.hl7.org/CodeSystem/goal-achievement
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding.code)
value
=
"
improving
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.achievementStatus.coding.display)
value
=
"
Improving
"
 />

</
coding
>

</
achievementStatus
>

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding.system)
value
=
"
http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding.code)
value
=
"
food-insecurity
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.category.coding.display)
value
=
"
Food Insecurity
"
 />

</
coding
>

</
category
>

<
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding.system)
value
=
"
http://snomed.info/sct
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding.code)
value
=
"
1078229009
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.description.coding.display)
value
=
"
Food security
"
 />

</
coding
>

</
description
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.subject.display)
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
[target](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target)
>

<
[measure](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding.code)
value
=
"
88124-3
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.measure.coding.display)
value
=
"
Food insecurity risk [HVS]
"
 />

</
coding
>

</
measure
>

<
[detailCodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detail)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detail.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detail.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detail.coding.code)
value
=
"
LA19983-8
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.detail.coding.display)
value
=
"
No risk
"
 />

</
coding
>

</
detailCodeableConcept
>

<
[dueDate](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.target.due)
value
=
"
2025-12-10
"
 />

</
target
>

<
[statusDate](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Goal.json&tab=details#Goal.statusDate)
value
=
"
2024-02-01
"
 />

</
Goal
>


| | |
| :--- | :--- |
| Goal.id[0] | food-insecurity-example-1 |
| Goal.meta[0].profile[0] | http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Goal |
| Goal.lifecycleStatus[0] | active |
| Goal.achievementStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/goal-achievement |
| Goal.achievementStatus[0].coding[0].code[0] | improving |
| Goal.achievementStatus[0].coding[0].display[0] | Improving |
| Goal.category[0].coding[0].system[0] | http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes |
| Goal.category[0].coding[0].code[0] | food-insecurity |
| Goal.category[0].coding[0].display[0] | Food Insecurity |
| Goal.description[0].coding[0].system[0] | http://snomed.info/sct |
| Goal.description[0].coding[0].code[0] | 1078229009 |
| Goal.description[0].coding[0].display[0] | Food security |
| Goal.subject[0].reference[0] | Patient/bh-patient-example |
| Goal.subject[0].display[0] | James Wolff |
| Goal.target[0].measure[0].coding[0].system[0] | http://loinc.org |
| Goal.target[0].measure[0].coding[0].code[0] | 88124-3 |
| Goal.target[0].measure[0].coding[0].display[0] | Food insecurity risk [HVS] |
| Goal.target[0].detail[0].coding[0].system[0] | http://loinc.org |
| Goal.target[0].detail[0].coding[0].code[0] | LA19983-8 |
| Goal.target[0].detail[0].coding[0].display[0] | No risk |
| Goal.target[0].due[0] | 2025-12-10 |
| Goal.statusDate[0] | 2024-02-01 |

