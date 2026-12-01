# Resource peanut-allergy-example-1 (AllergyIntolerance)



## Resource Content

```json
{
  "resourceType" : "AllergyIntolerance",
  "id" : "peanut-allergy-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-allergyintolerance|6.1.0"]
  },
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical",
      "code" : "active"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-verification",
      "code" : "confirmed"
    }]
  },
  "category" : ["food"],
  "criticality" : "high",
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "762952008",
      "display" : "Peanut (substance)"
    }],
    "text" : "Peanut"
  },
  "patient" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "reaction" : [{
    "manifestation" : [{
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "39579001",
        "display" : "Anaphylaxis (disorder)"
      }]
    }]
  }]
}

```
