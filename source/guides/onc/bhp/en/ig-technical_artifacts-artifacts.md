# package:fhir.onc.bhp@0.2.0 | Artifact Index - FHIR R4

# 4.3.0. Artifact Index

This page provides a list of the FHIR artifacts defined as part of this implementation guide.

## 4.3.0.1. Profiles

| | |
| :--- | :--- |
| [Behavioral Health Grant Funding Information](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md) | This profile defines the structure and terminology for Observations related to Program ID, number, and funding type. Feedback is requested throughout this profile, specifically do standard concepts exist for .category, .code, and .value[x]? Also, use of a complex extension to represent both grant number and program ID. |
| [Grant Program ID and Number](ig-technical_artifacts-artifacts-structuredefinition-program-info.md) | This complex extension defines the representation of Grant Program ID as well as grant number. |
| [Mental Health Clinical Notes](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md) | This profile on US Core DocumentReference constrains type to be of five allowable mental health clinical note types via binding to Mental Health Clinical Notes (ValueSet) |

## 4.3.0.2. Terminology

| | |
| :--- | :--- |
| [Behavioral Health Program Funding Type Codes](ig-technical_artifacts-artifacts-codesystem-bh-funding-type-codes.md) | This CodeSystem defines coded concepts pertaining to a Behavioral Health program/grant. |
| [Behavioral Health Program Funding Types](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) | This ValueSet defines coded concepts pertaining to a Behavioral Health program/grant. |
| [Mental Health Clinical Note Types](ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.md) | This ValueSet defines the LOINC codes for Mental Health Clinical Note types. |

## 4.3.0.3. Examples

| | |
| :--- | :--- |
| [example-fall-adverse-event-example-1](ig-technical_artifacts-artifacts-example-fall-adverse-event-example-1.md) | Example of patient adverse fall event |
| [example-peanut-allergy-example-1](ig-technical_artifacts-artifacts-example-peanut-allergy-example-1.md) | Example of patient documented peanut allergy |
| [example-penicillin-allergy-example-1](ig-technical_artifacts-artifacts-example-penicillin-allergy-example-1.md) | Example of patient documented penicillin allergy |
| [example-bh-care-team-example-1](ig-technical_artifacts-artifacts-example-bh-care-team-example-1.md) | Example of a mental health counselor as part of the care team |
| [example-chest-pain-condition-example-1](ig-technical_artifacts-artifacts-example-chest-pain-condition-example-1.md) | Example of patient chest pain |
| [example-depression-condition-example-1](ig-technical_artifacts-artifacts-example-depression-condition-example-1.md) | Example of patient depression |
| [example-diabetes-condition-example-1](ig-technical_artifacts-artifacts-example-diabetes-condition-example-1.md) | Example of patient diabetes |
| [example-grief-condition-example-1](ig-technical_artifacts-artifacts-example-grief-condition-example-1.md) | Example of patient history of grief |
| [example-panic-attack-condition-example-1](ig-technical_artifacts-artifacts-example-panic-attack-condition-example-1.md) | Example of patients panic attack condition |
| [example-substance-abuse-condition-example-1](ig-technical_artifacts-artifacts-example-substance-abuse-condition-example-1.md) | Example of patient history of substance use |
| [example-SDOHCC-ConsentInformationDisclosure-example-1](ig-technical_artifacts-artifacts-example-SDOHCC-ConsentInformationDisclosure-example-1.md) | Example of patient HIPAA consent form for mental health providers (custodian). The consent (PDF form) content is encoded (base64) |
| [example-medicaid-coverage-example-1](ig-technical_artifacts-artifacts-example-medicaid-coverage-example-1.md) | Example of patient Medicaid coverage |
| [example-ekg-impression-report-example-1](ig-technical_artifacts-artifacts-example-ekg-impression-report-example-1.md) | Example of patient ekg impression |
| [example-mental-health-consult-note-example-1](ig-technical_artifacts-artifacts-example-mental-health-consult-note-example-1.md) | Example of a mental health consult note. Clinical details of note content are encoded (base64) |
| [example-mental-health-discharge-summary-example-1](ig-technical_artifacts-artifacts-example-mental-health-discharge-summary-example-1.md) | Example of a mental health dsicharge summary note. Clinical details of note content are encoded (base64) |
| [example-mental-health-hx-physical-example-1](ig-technical_artifacts-artifacts-example-mental-health-hx-physical-example-1.md) | Example of a mental health history and physical note. Clinical details of note content are encoded (base64) |
| [example-mental-health-procedure-example-1](ig-technical_artifacts-artifacts-example-mental-health-procedure-example-1.md) | Example of a mental health procedure note. Clinical details of note content are encoded (base64) |
| [example-mental-health-progress-example-1](ig-technical_artifacts-artifacts-example-mental-health-progress-example-1.md) | Example of a mental health progress note. Clinical details of note content are encoded (base64) |
| [example-discharge-encounter-example-3](ig-technical_artifacts-artifacts-example-discharge-encounter-example-3.md) | Example of patient discharge encounter |
| [example-ed-encounter-example-1](ig-technical_artifacts-artifacts-example-ed-encounter-example-1.md) | Example of patient emergency room encounter |
| [example-obs-encounter-example-2](ig-technical_artifacts-artifacts-example-obs-encounter-example-2.md) | Example of patient observation encounter |
| [example-pcp-encounter-example-4](ig-technical_artifacts-artifacts-example-pcp-encounter-example-4.md) | Example of patient ambulatory encounter with primary care provider |
| [example-food-insecurity-example-1](ig-technical_artifacts-artifacts-example-food-insecurity-example-1.md) | Example of food insecurity (goal) |
| [example-housing-insecurity-example-1](ig-technical_artifacts-artifacts-example-housing-insecurity-example-1.md) | Example of housing insecurity (goal) |
| [example-social-connection-example-1](ig-technical_artifacts-artifacts-example-social-connection-example-1.md) | Example of an improving patient goal improve toward adequate social participation |
| [example-transportation-insecurity-example-1](ig-technical_artifacts-artifacts-example-transportation-insecurity-example-1.md) | Example of transportation insecurity (goal) |
| [example-flu-vaccine-example-1](ig-technical_artifacts-artifacts-example-flu-vaccine-example-1.md) | Example of patient flu vaccine (immunization) |
| [example-ed-location-example-1](ig-technical_artifacts-artifacts-example-ed-location-example-1.md) | Example of emergency dept. location |
| [example-obs-location-example-1](ig-technical_artifacts-artifacts-example-obs-location-example-1.md) | Example of patient observation |
| [example-benzo-medication-example-1](ig-technical_artifacts-artifacts-example-benzo-medication-example-1.md) | Example of patient benzo medication |
| [example-bupropion-dispense-example-1](ig-technical_artifacts-artifacts-example-bupropion-dispense-example-1.md) | Example of patient bupropion dispensed from a community health center pharmacy |
| [example-ativan-discharge-med-example-1](ig-technical_artifacts-artifacts-example-ativan-discharge-med-example-1.md) | Example of discharge medication order of ativan |
| [example-benzo-order-example-1](ig-technical_artifacts-artifacts-example-benzo-order-example-1.md) | Example of patient benzo medication order from ED setting |
| [example-bupropion-discharge-med-example-1](ig-technical_artifacts-artifacts-example-bupropion-discharge-med-example-1.md) | Example of discharge medication order of bupropion |
| [example-metformin-discharge-med-example-1](ig-technical_artifacts-artifacts-example-metformin-discharge-med-example-1.md) | Example of discharge medication order of metformin |
| [example-paroxetine-discharge-med-example-1](ig-technical_artifacts-artifacts-example-paroxetine-discharge-med-example-1.md) | Example of discharge medication order of paroxetine. This example includes a US Core 7.0.0 MedicationAdherence extension |
| [example-anxiety-assessment-observation-example-1](ig-technical_artifacts-artifacts-example-anxiety-assessment-observation-example-1.md) | Example of patient anxiety assessment/screening |
| [example-average-blood-pressure-example-1](ig-technical_artifacts-artifacts-example-average-blood-pressure-example-1.md) | Example of patient average blood pressure |
| [example-bh-grant-info-observation-example-1](ig-technical_artifacts-artifacts-example-bh-grant-info-observation-example-1.md) | Example of patient observation |
| [example-blood-pressure-example-1](ig-technical_artifacts-artifacts-example-blood-pressure-example-1.md) | Example of patient systolic and diastolic blood pressure measurements |
| [example-cognitive-status-observation-example-3](ig-technical_artifacts-artifacts-example-cognitive-status-observation-example-3.md) | Example of a mental/cognitive health status assessment/screening |
| [example-disability-status-observation-example-1](ig-technical_artifacts-artifacts-example-disability-status-observation-example-1.md) | Example of disability status health status assessment/screening |
| [example-ekg-observation-example-1](ig-technical_artifacts-artifacts-example-ekg-observation-example-1.md) | Example of patient ekg test result |
| [example-heart-rate-example-1](ig-technical_artifacts-artifacts-example-heart-rate-example-1.md) | Example of patient heart rate |
| [example-height-example-1](ig-technical_artifacts-artifacts-example-height-example-1.md) | Example of patient body height |
| [example-hemoglobin-a1c-example-1](ig-technical_artifacts-artifacts-example-hemoglobin-a1c-example-1.md) | Example of Hemoglobin A1c test result |
| [example-no-morphine-preference-observation-example-1](ig-technical_artifacts-artifacts-example-no-morphine-preference-observation-example-1.md) | Example of patient treatment preference for no morphine |
| [example-non-smoker-example-1](ig-technical_artifacts-artifacts-example-non-smoker-example-1.md) | Example of patient smoking status |
| [example-oxygen-saturation-example-1](ig-technical_artifacts-artifacts-example-oxygen-saturation-example-1.md) | Example of patient oxygen saturation |
| [example-pregnancy-status-example-1](ig-technical_artifacts-artifacts-example-pregnancy-status-example-1.md) | Example of patient pregnancy status |
| [example-provider-preference-observation-example-2](ig-technical_artifacts-artifacts-example-provider-preference-observation-example-2.md) | Example of patient preference for healthcare professiona |
| [example-respiratory-rate-example-1](ig-technical_artifacts-artifacts-example-respiratory-rate-example-1.md) | Example of patient respiratory rate |
| [example-temperature-example-1](ig-technical_artifacts-artifacts-example-temperature-example-1.md) | Example of patient body temperature |
| [example-usual-work-example-1](ig-technical_artifacts-artifacts-example-usual-work-example-1.md) | Example of patient usual occupation as a citrus farm worker |
| [example-weight-example-1](ig-technical_artifacts-artifacts-example-weight-example-1.md) | Example of patient's weight |
| [example-fl-medicaid-example-1](ig-technical_artifacts-artifacts-example-fl-medicaid-example-1.md) | Example of Florida Medicaid (organization) - MyACCESS |
| [example-mh-provider-example-1](ig-technical_artifacts-artifacts-example-mh-provider-example-1.md) | Example of patient mental health provider |
| [example-bh-patient-example](ig-technical_artifacts-artifacts-example-bh-patient-example.md) | Example of patient demographic information, which includes Veteran Status (missing from narrative) |
| [example-ed-physician-example-1](ig-technical_artifacts-artifacts-example-ed-physician-example-1.md) | Example of emergency room physician care team member |
| [example-mental-health-provider-example-1](ig-technical_artifacts-artifacts-example-mental-health-provider-example-1.md) | Example of mental health provider |
| [example-pcp-provider-example-1](ig-technical_artifacts-artifacts-example-pcp-provider-example-1.md) | Example of Primary Care Provider |
| [example-alcohol-prevetion-education-example-1](ig-technical_artifacts-artifacts-example-alcohol-prevetion-education-example-1.md) | Example of patient alcohol cessation education |
| [example-bh-prevention-education-program-example-1](ig-technical_artifacts-artifacts-example-bh-prevention-education-program-example-1.md) | Example of education service provided to patient |
| [example-harm-reduction-example-1](ig-technical_artifacts-artifacts-example-harm-reduction-example-1.md) | Example of patient harm reduction program |
| [example-BHP-QuestionnaireResponsePRAPAREExample-1](ig-technical_artifacts-artifacts-example-BHP-QuestionnaireResponsePRAPAREExample-1.md) | Example of SDOH assessment/screening |
| [example-C-SSRS-example-1](ig-technical_artifacts-artifacts-example-C-SSRS-example-1.md) | Example of suicide risk assessment/screening |
| [example-ace-example-1](ig-technical_artifacts-artifacts-example-ace-example-1.md) | Example of a mental trauma or PTSD assessment/screening |
| [example-alcohol-use-identification-test-1](ig-technical_artifacts-artifacts-example-alcohol-use-identification-test-1.md) | Example of patient alcohol abuse health status assessment/screening |
| [example-barthel-index-functional-status-example-1](ig-technical_artifacts-artifacts-example-barthel-index-functional-status-example-1.md) | Example of patient barthel index functional status (panel) |
| [example-hark-example-1](ig-technical_artifacts-artifacts-example-hark-example-1.md) | Example of interpersonal violence assessment/screening |
| [example-phq-9-example-1](ig-technical_artifacts-artifacts-example-phq-9-example-1.md) | Example of a depression assessment/screening |
| [example-adult-child-relatedperson-example-1](ig-technical_artifacts-artifacts-example-adult-child-relatedperson-example-1.md) | Example of patient related person |
| [example-sdoh-referral-example-1](ig-technical_artifacts-artifacts-example-sdoh-referral-example-1.md) | Example of patient referral to a peer coaching program |

