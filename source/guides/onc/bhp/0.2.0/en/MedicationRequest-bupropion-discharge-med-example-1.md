# Resource bupropion-discharge-med-example-1 (MedicationRequest)



## Resource Content

```json
{
  "resourceType" : "MedicationRequest",
  "id" : "bupropion-discharge-med-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0"]
  },
  "status" : "completed",
  "intent" : "order",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/medicationrequest-category",
      "code" : "discharge",
      "display" : "Discharge"
    }]
  }],
  "medicationCodeableConcept" : {
    "coding" : [{
      "system" : "http://www.nlm.nih.gov/research/umls/rxnorm",
      "code" : "993532",
      "display" : "bupropion hydrochloride 200 MG"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "encounter" : {
    "reference" : "Encounter/ed-encounter-example-1",
    "display" : "Emergency Department"
  },
  "requester" : {
    "reference" : "Practitioner/ed-physician-example-1"
  }
}

```
